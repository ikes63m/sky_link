<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    public function index()
    {
        $flights = Flight::with(['aircraft', 'gateAssignments.gate'])
            ->orderBy('scheduled_departure', 'asc')
            ->get();
        
        return response()->json(['data' => $flights]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'aircraft_id' => 'required|exists:aircraft,aircraft_id',
            'airline_code' => 'required|string|max:3',
            'flight_number' => 'required|string|max:10',
            'origin_airport_iata' => 'required|string|max:3',
            'destination_airport_iata' => 'required|string|max:3',
            'scheduled_departure' => 'required|date',
            'status' => 'required|in:Scheduled,Airborne,Landed,Delayed,Canceled',
            'current_passenger_count' => 'nullable|integer|min:0',
        ]);

        $flight = Flight::create($validated);
        $flight->load(['aircraft', 'gateAssignments.gate']);

        $this->logActivity('created', 'Flight', $flight->flight_id, $request->ip(), 'Flight created', ['new' => $validated]);

        return response()->json($flight, 201);
    }

    public function show(string $id)
    {
        $flight = Flight::with(['aircraft', 'gateAssignments.gate', 'passengerManifests'])
            ->findOrFail($id);
        
        return response()->json($flight);
    }

    public function update(Request $request, string $id)
    {
        $flight = Flight::findOrFail($id);
        
        $validated = $request->validate([
            'aircraft_id' => 'sometimes|exists:aircraft,aircraft_id',
            'airline_code' => 'sometimes|string|max:3',
            'flight_number' => 'sometimes|string|max:10',
            'origin_airport_iata' => 'sometimes|string|max:3',
            'destination_airport_iata' => 'sometimes|string|max:3',
            'scheduled_departure' => 'sometimes|date',
            'actual_arrival' => 'nullable|date',
            'status' => 'sometimes|in:Scheduled,Airborne,Landed,Delayed,Canceled',
            'current_passenger_count' => 'nullable|integer|min:0',
        ]);

        $before = $flight->toArray();
        $flight->update($validated);
        $flight->load(['aircraft', 'gateAssignments.gate']);

        $this->logActivity('updated', 'Flight', $flight->flight_id, $request->ip(), 'Flight updated', ['before' => $before, 'after' => $validated]);

        return response()->json($flight);
    }

    public function destroy(string $id)
    {
        $flight = Flight::findOrFail($id);
        $entityId = $flight->flight_id;
        $before = $flight->toArray();
        $flight->delete();

        $this->logActivity('deleted', 'Flight', $entityId, request()->ip(), 'Flight deleted', ['before' => $before]);
        return response()->json(['message' => 'Flight deleted successfully'], 200);
    }

    public function radar()
    {
        $flights = Flight::with(['aircraft'])
            ->whereIn('status', ['Scheduled', 'Airborne', 'Landed'])
            ->where('scheduled_departure', '>=', now()->subHours(2))
            ->where('scheduled_departure', '<=', now()->addHours(4))
            ->get();
        
        return response()->json(['data' => $flights]);
    }

    public function updateETA(Request $request, string $id)
    {
        $flight = Flight::findOrFail($id);
        $old = $flight->actual_arrival;
        $flight->actual_arrival = $request->input('eta');
        $flight->save();
        $this->logActivity('updated', 'Flight', $flight->flight_id, $request->ip(), 'ETA updated', ['before' => ['actual_arrival' => $old], 'after' => ['actual_arrival' => $flight->actual_arrival]]);
        return response()->json(['message' => 'ETA updated successfully', 'flight' => $flight]);
    }

    private function logActivity(string $action, string $entityType, ?string $entityId, ?string $ip, ?string $description = null, ?array $changes = null): void
    {
        try {
            ActivityLog::create([
                'action' => $action,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'caused_by_employee_id' => null,
                'ip_address' => $ip,
                'description' => $description,
                'changes' => $changes,
            ]);
        } catch (\Throwable $e) {
            // Best-effort logging; do not block main flow
        }
    }
}
