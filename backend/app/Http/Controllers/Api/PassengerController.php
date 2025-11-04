<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PassengerManifest;
use Illuminate\Http\Request;

class PassengerController extends Controller
{
    public function index()
    {
        $passengers = PassengerManifest::with(['flight', 'connectionFlight'])
            ->orderBy('created_at', 'desc')
            ->paginate(100);
        
        return response()->json(['data' => $passengers]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'flight_id' => 'required|exists:flights,flight_id',
            'ticket_number' => 'required|string|max:20|unique:passenger_manifests,ticket_number',
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'seat_number' => 'nullable|string|max:5',
            'check_in_time' => 'nullable|date',
            'security_status' => 'required|in:Not Cleared,Cleared,Pre-Check',
            'baggage_tag_number' => 'nullable|string|max:20',
            'connection_flight_id' => 'nullable|exists:flights,flight_id',
            'is_tight_connection' => 'boolean',
        ]);

        $passenger = PassengerManifest::create($validated);
        $passenger->load(['flight', 'connectionFlight']);

        return response()->json($passenger, 201);
    }

    public function show(string $id)
    {
        $passenger = PassengerManifest::with(['flight', 'connectionFlight'])
            ->findOrFail($id);
        
        return response()->json($passenger);
    }

    public function update(Request $request, string $id)
    {
        $passenger = PassengerManifest::findOrFail($id);
        
        $validated = $request->validate([
            'flight_id' => 'sometimes|exists:flights,flight_id',
            'ticket_number' => 'sometimes|string|max:20|unique:passenger_manifests,ticket_number,' . $id . ',passenger_manifest_id',
            'first_name' => 'sometimes|string|max:50',
            'last_name' => 'sometimes|string|max:50',
            'seat_number' => 'nullable|string|max:5',
            'check_in_time' => 'nullable|date',
            'security_status' => 'sometimes|in:Not Cleared,Cleared,Pre-Check',
            'baggage_tag_number' => 'nullable|string|max:20',
            'connection_flight_id' => 'nullable|exists:flights,flight_id',
            'is_tight_connection' => 'boolean',
        ]);

        $passenger->update($validated);
        $passenger->load(['flight', 'connectionFlight']);

        return response()->json($passenger);
    }

    public function destroy(string $id)
    {
        $passenger = PassengerManifest::findOrFail($id);
        $passenger->delete();

        return response()->json(['message' => 'Passenger deleted successfully'], 200);
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $passengers = PassengerManifest::with(['flight', 'connectionFlight'])
            ->where(function($q) use ($query) {
                $q->where('ticket_number', 'LIKE', "%{$query}%")
                  ->orWhere('first_name', 'LIKE', "%{$query}%")
                  ->orWhere('last_name', 'LIKE', "%{$query}%")
                  ->orWhereHas('flight', function($flightQ) use ($query) {
                      $flightQ->where('flight_number', 'LIKE', "%{$query}%");
                  });
            })
            ->get();
        
        return response()->json(['data' => $passengers]);
    }
}
