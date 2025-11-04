<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SecurityIncident;
use Illuminate\Http\Request;

class SecurityController extends Controller
{
    public function index()
    {
        $incidents = SecurityIncident::with(['flight', 'gate', 'dispatchedEmployee'])
            ->orderBy('reported_time', 'desc')
            ->get();
        
        return response()->json(['data' => $incidents]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'flight_id' => 'nullable|exists:flights,flight_id',
            'gate_id' => 'nullable|exists:gates,gate_id',
            'incident_type' => 'required|in:Dwell Time Alert,Unattended Item,Access Breach,Screening Anomaly',
            'description' => 'required|string',
            'severity' => 'required|in:Low,Medium,High,Critical',
            'reported_time' => 'nullable|date',
            'resolution_status' => 'in:New,Investigating,Resolved,Closed',
            'dispatched_employee_id' => 'nullable|exists:employees,employee_id',
            'resolution_details' => 'nullable|string',
            'retained_data_link' => 'nullable|string|max:255',
        ]);

        $incident = SecurityIncident::create($validated);
        $incident->load(['flight', 'gate', 'dispatchedEmployee']);

        return response()->json($incident, 201);
    }

    public function show(string $id)
    {
        $incident = SecurityIncident::with(['flight', 'gate', 'dispatchedEmployee'])
            ->findOrFail($id);
        
        return response()->json($incident);
    }

    public function update(Request $request, string $id)
    {
        $incident = SecurityIncident::findOrFail($id);
        
        $validated = $request->validate([
            'flight_id' => 'nullable|exists:flights,flight_id',
            'gate_id' => 'nullable|exists:gates,gate_id',
            'incident_type' => 'sometimes|in:Dwell Time Alert,Unattended Item,Access Breach,Screening Anomaly',
            'description' => 'sometimes|string',
            'severity' => 'sometimes|in:Low,Medium,High,Critical',
            'reported_time' => 'nullable|date',
            'resolution_status' => 'sometimes|in:New,Investigating,Resolved,Closed',
            'dispatched_employee_id' => 'nullable|exists:employees,employee_id',
            'resolution_details' => 'nullable|string',
            'retained_data_link' => 'nullable|string|max:255',
        ]);

        $incident->update($validated);
        $incident->load(['flight', 'gate', 'dispatchedEmployee']);

        return response()->json($incident);
    }

    public function destroy(string $id)
    {
        $incident = SecurityIncident::findOrFail($id);
        $incident->delete();

        return response()->json(['message' => 'Incident deleted successfully'], 200);
    }

    public function generateReport()
    {
        $incidents = SecurityIncident::where('reported_time', '>=', now()->subHours(24))
            ->with(['flight', 'gate', 'dispatchedEmployee'])
            ->get();
        
        return response()->json([
            'message' => 'Report generated',
            'incidents' => $incidents,
            'count' => $incidents->count(),
            'generated_at' => now()
        ]);
    }

    public function dwellAlert(Request $request)
    {
        $validated = $request->validate([
            'gate_id' => 'nullable|exists:gates,gate_id',
            'description' => 'required|string',
            'dwell_time_minutes' => 'required|integer|min:1',
        ]);

        $incident = SecurityIncident::create([
            'gate_id' => $validated['gate_id'] ?? null,
            'incident_type' => 'Dwell Time Alert',
            'description' => $validated['description'] . ' - Dwell time: ' . $validated['dwell_time_minutes'] . ' minutes',
            'severity' => $validated['dwell_time_minutes'] > 10 ? 'High' : 'Medium',
            'resolution_status' => 'New',
        ]);

        return response()->json($incident, 201);
    }
}
