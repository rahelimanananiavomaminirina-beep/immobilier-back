<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Appointment;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PropertyApiController extends Controller
{
    /**
     * Get list of properties with filters.
     */
    public function index(Request $request)
    {
        $query = Property::query()->with(['images', 'agent.user', 'agent.agency']);

        // Filter by Transaction Type (vente, location)
        if ($request->filled('type_transaction')) {
            $query->where('type_transaction', $request->input('type_transaction'));
        }

        // Filter by Property Type (maison, appartement, etc.)
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        // Filter by Price Range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        // Filter by Surface Range
        if ($request->filled('min_surface')) {
            $query->where('surface', '>=', (float) $request->input('min_surface'));
        }
        if ($request->filled('max_surface')) {
            $query->where('surface', '<=', (float) $request->input('max_surface'));
        }

        // Filter by GPS Coordinates and Radius (Haversine Formula)
        if ($request->filled('latitude') && $request->filled('longitude')) {
            $latitude = (float) $request->input('latitude');
            $longitude = (float) $request->input('longitude');
            $radius = (float) $request->input('radius', 10); // Default 10km radius

            $query->selectRaw("properties.*, (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance", [$latitude, $longitude, $latitude])
                  ->having('distance', '<=', $radius)
                  ->orderBy('distance');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $properties = $query->get();

        return response()->json($properties);
    }

    /**
     * Get detail of a property.
     */
    public function show($id)
    {
        $property = Property::with(['images', 'agent.user', 'agent.agency'])->find($id);

        if (!$property) {
            return response()->json(['message' => 'Bien non trouvé.'], 404);
        }

        return response()->json($property);
    }

    /**
     * Request a visit (demande de visite).
     */
    public function storeAppointment(Request $request, $id)
    {
        $property = Property::find($id);
        if (!$property) {
            return response()->json(['message' => 'Bien non trouvé.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'appointment_date' => 'required|date|after:now',
            'message' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $appointment = Appointment::create([
            'property_id' => $property->id,
            'client_id' => $request->user()->id,
            'appointment_date' => $request->appointment_date,
            'status' => 'pending',
            'message' => $request->message,
        ]);

        return response()->json([
            'message' => 'Demande de visite enregistrée avec succès.',
            'appointment' => $appointment
        ], 201);
    }

    /**
     * Toggle favorite property for client.
     */
    public function toggleFavorite(Request $request, $id)
    {
        $property = Property::find($id);
        if (!$property) {
            return response()->json(['message' => 'Bien non trouvé.'], 404);
        }

        $user = $request->user();
        $favorite = Favorite::where('user_id', $user->id)
                            ->where('property_id', $property->id)
                            ->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json(['message' => 'Bien retiré des favoris.', 'is_favorite' => false]);
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'property_id' => $property->id,
            ]);
            return response()->json(['message' => 'Bien ajouté aux favoris.', 'is_favorite' => true]);
        }
    }
}
