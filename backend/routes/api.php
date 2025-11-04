<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FlightController;
use App\Http\Controllers\Api\PassengerController;
use App\Http\Controllers\Api\GateController;
use App\Http\Controllers\Api\TurnaroundTaskController;
use App\Http\Controllers\Api\SecurityController;
use App\Http\Controllers\Api\AircraftController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\ActivityController;

// Flight routes
Route::apiResource('flights', FlightController::class);
Route::get('/flights/radar/live', [FlightController::class, 'radar']);
Route::put('/flights/{id}/eta', [FlightController::class, 'updateETA']);

// Passenger routes
Route::get('/passengers/search', [PassengerController::class, 'search']);
Route::apiResource('passengers', PassengerController::class);

// Gate routes
Route::apiResource('gates', GateController::class);
Route::post('/gates/{id}/assign', [GateController::class, 'assign']);
Route::post('/gates/{id}/maintenance', [GateController::class, 'createMaintenanceWindow']);
Route::get('/gates/optimize/{flight_id}', [GateController::class, 'optimize']);

// Turnaround Task routes
Route::apiResource('tasks', TurnaroundTaskController::class);
Route::put('/tasks/{id}/status', [TurnaroundTaskController::class, 'updateStatus']);
Route::get('/tasks/assignment/{assignment_id}', [TurnaroundTaskController::class, 'byAssignment']);

// Security routes
Route::apiResource('security/incidents', SecurityController::class);
Route::get('/security/reports', [SecurityController::class, 'generateReport']);
Route::post('/security/dwell-alert', [SecurityController::class, 'dwellAlert']);

// Aircraft routes
Route::get('/aircraft', [AircraftController::class, 'index']);

// Employee routes
Route::get('/employees', [EmployeeController::class, 'index']);

// Activity routes
Route::get('/activities', [ActivityController::class, 'index']);

// Health check
Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'timestamp' => now()]);
});

