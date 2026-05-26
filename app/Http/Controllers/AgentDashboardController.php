<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Appointment;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AgentDashboardController extends Controller
{
    /**
     * Show Agent Login Form.
     */
    public function showLoginForm()
    {
        if (Auth::check() && Auth::user()->role === 'agent') {
            return redirect()->route('agent.dashboard');
        }
        return view('agent.login');
    }

    /**
     * Handle Agent Login.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($user->role === 'agent') {
                $request->session()->regenerate();
                return redirect()->route('agent.dashboard');
            }

            Auth::logout();
            return back()->withErrors([
                'email' => 'Accès réservé aux agents immobiliers.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Les identifiants ne correspondent pas à nos enregistrements.',
        ]);
    }

    /**
     * Handle Agent Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('agent.login');
    }

    /**
     * Show Agent Dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $agent = $user->agent;

        if (!$agent) {
            Auth::logout();
            return redirect()->route('agent.login')->withErrors(['email' => 'Profil agent introuvable.']);
        }

        // Fetch properties with images count
        $properties = Property::where('agent_id', $agent->id)
            ->with(['images'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Fetch visit appointments with client name
        $appointments = Appointment::whereIn('property_id', $properties->pluck('id'))
            ->with(['property', 'client'])
            ->orderBy('appointment_date', 'asc')
            ->get();

        // Stats
        $stats = [
            'total' => $properties->count(),
            'vente' => $properties->where('type_transaction', 'vente')->count(),
            'location' => $properties->where('type_transaction', 'location')->count(),
            'appointments_pending' => $appointments->where('status', 'pending')->count(),
        ];

        return view('agent.dashboard', compact('properties', 'appointments', 'stats', 'user'));
    }

    /**
     * Store new property from dashboard.
     */
    public function storeProperty(Request $request)
    {
        $agent = Auth::user()->agent;

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|string|in:maison,appartement,terrain,bureau',
            'type_transaction' => 'required|string|in:vente,location',
            'price' => 'required|numeric|min:0',
            'surface' => 'required|numeric|min:0',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'address' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);

        $property = Property::create([
            'agent_id' => $agent->id,
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'type_transaction' => $request->type_transaction,
            'price' => $request->price,
            'surface' => $request->surface,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'address' => $request->address,
            'status' => 'active',
        ]);

        if ($request->hasFile('image')) {
            $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('images/properties'), $imageName);
            $imagePath = 'images/properties/' . $imageName;

            Image::create([
                'property_id' => $property->id,
                'path' => $imagePath,
                'is_primary' => true,
            ]);
        }

        return redirect()->route('agent.dashboard')->with('success', 'Bien immobilier ajouté avec succès.');
    }

    /**
     * Update existing property status/details.
     */
    public function updateProperty(Request $request, $id)
    {
        $agent = Auth::user()->agent;
        $property = Property::where('agent_id', $agent->id)->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|string|in:maison,appartement,terrain,bureau',
            'type_transaction' => 'required|string|in:vente,location',
            'price' => 'required|numeric|min:0',
            'surface' => 'required|numeric|min:0',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'address' => 'required|string|max:255',
            'status' => 'required|string|in:active,sold,rented',
        ]);

        $property->update([
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'type_transaction' => $request->type_transaction,
            'price' => $request->price,
            'surface' => $request->surface,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'address' => $request->address,
            'status' => $request->status,
        ]);

        return redirect()->route('agent.dashboard')->with('success', 'Bien immobilier mis à jour avec succès.');
    }

    /**
     * Delete property.
     */
    public function deleteProperty($id)
    {
        $agent = Auth::user()->agent;
        $property = Property::where('agent_id', $agent->id)->findOrFail($id);
        
        // Delete associated files if any
        foreach ($property->images as $img) {
            $fullPath = public_path($img->path);
            if (file_exists($fullPath) && is_file($fullPath)) {
                @unlink($fullPath);
            }
        }

        $property->delete();

        return redirect()->route('agent.dashboard')->with('success', 'Bien immobilier supprimé avec succès.');
    }

    /**
     * Accept or decline a visit request.
     */
    public function updateAppointmentStatus(Request $request, $id)
    {
        $agent = Auth::user()->agent;
        $appointment = Appointment::with('property')
            ->whereHas('property', function ($query) use ($agent) {
                $query->where('agent_id', $agent->id);
            })
            ->findOrFail($id);

        $request->validate([
            'status' => 'required|string|in:confirmed,cancelled,completed',
        ]);

        $appointment->update([
            'status' => $request->status,
        ]);

        return redirect()->route('agent.dashboard')->with('success', 'Statut de la demande de visite mis à jour.');
    }
}
