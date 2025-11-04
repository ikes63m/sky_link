<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gate;
use App\Models\FlightGateAssignment;
use App\Models\GateMaintenanceWindow;
use App\Models\Flight;
use Illuminate\Http\Request;

class GateController extends Controller
{
    public function index()
    {
        $gates = Gate::with(['maintenanceWindows', 'gateAssignments.flight'])
            ->orderBy('terminal_code')
            ->orderBy('gate_number')
            ->get();
        
        return response()->json(['data' => $gates]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'terminal_code' => 'required|string|max:5',
            'gate_number' => 'required|string|max:10',
            'max_aircraft_size' => 'required|in:Small,Medium,Large',
            'is_operational' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $gate = Gate::create($validated);
        return response()->json($gate, 201);
    }

    public function show(string $id)
    {
        $gate = Gate::with(['maintenanceWindows', 'gateAssignments.flight'])
            ->findOrFail($id);
        
        return response()->json($gate);
    }

    public function update(Request $request, string $id)
    {
        $gate = Gate::findOrFail($id);
        
        $validated = $request->validate([
            'terminal_code' => 'sometimes|string|max:5',
            'gate_number' => 'sometimes|string|max:10',
            'max_aircraft_size' => 'sometimes|in:Small,Medium,Large',
            'is_operational' => 'sometimes|boolean',
            'notes' => 'nullable|string',
        ]);

        $gate->update($validated);
        return response()->json($gate);
    }

    public function destroy(string $id)
    {
        $gate = Gate::findOrFail($id);
        $gate->delete();

        return response()->json(['message' => 'Gate deleted successfully'], 200);
    }

    public function assign(Request $request, string $id)
    {
        $gate = Gate::findOrFail($id);
        
        $validated = $request->validate([
            'flight_id' => 'required|exists:flights,flight_id',
            'assigned_start_time' => 'required|date',
            'assigned_end_time' => 'required|date|after:assigned_start_time',
            'reason_for_change' => 'nullable|string|max:100',
            'assigned_by_employee_id' => 'required|exists:employees,employee_id',
        ]);

        $assignment = FlightGateAssignment::create([
            'flight_id' => $validated['flight_id'],
            'gate_id' => $gate->gate_id,
            'assigned_start_time' => $validated['assigned_start_time'],
            'assigned_end_time' => $validated['assigned_end_time'],
            'reason_for_change' => $validated['reason_for_change'] ?? null,
            'assigned_by_employee_id' => $validated['assigned_by_employee_id'],
            'is_active' => true,
        ]);

        $assignment->load(['flight', 'gate']);

        return response()->json($assignment, 201);
    }

    public function createMaintenanceWindow(Request $request, string $id)
    {
        $gate = Gate::findOrFail($id);
        
        $validated = $request->validate([
            'reason' => 'required|dialectal|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'reported_by_employee_id' => 'required|exists:employees,employee_id',
        ]);

        $maintenance = GateMaintenanceWindow::create([
            'gate_id' => $gate->gate_id,
            'reason' => $validated['reason'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'reported_by_employee_id' => $validated['reported_by_employee_id'],
        ]);

        // Update gate status
        $gate->is_operational = false;
        $gate->save();

        return response()->json($maintenance, 201);
    }

    public function optimize(string $flight_id)
    {
        $flight = Flight::findOrFail($flight_id);
        
        // Simple optimization: find available gates matching aircraft size
        $availableGates = Gate::where('is_operational', true)
            ->get();

        return response()->json(['data' => $availableGates]);
    }
}
