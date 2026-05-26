<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\AgentDashboardController;

Route::get('/', function () {
    return redirect()->route('agent.login');
});

// Agent authentication
Route::get('/agent/login', [AgentDashboardController::class, 'showLoginForm'])->name('agent.login');
Route::post('/agent/login', [AgentDashboardController::class, 'login'])->name('agent.login.post');

// Authenticated agent group
Route::middleware(['auth', 'role:agent'])->group(function () {
    Route::get('/agent/dashboard', [AgentDashboardController::class, 'index'])->name('agent.dashboard');
    Route::post('/agent/logout', [AgentDashboardController::class, 'logout'])->name('agent.logout');
    
    // Property management
    Route::post('/agent/properties', [AgentDashboardController::class, 'storeProperty'])->name('agent.properties.store');
    Route::put('/agent/properties/{id}', [AgentDashboardController::class, 'updateProperty'])->name('agent.properties.update');
    Route::delete('/agent/properties/{id}', [AgentDashboardController::class, 'deleteProperty'])->name('agent.properties.delete');
    
    // Visit requests status updates
    Route::post('/agent/appointments/{id}/status', [AgentDashboardController::class, 'updateAppointmentStatus'])->name('agent.appointments.status');
});
