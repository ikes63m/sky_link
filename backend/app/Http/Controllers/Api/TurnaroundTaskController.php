<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TurnaroundTask;
use Illuminate\Http\Request;

class TurnaroundTaskController extends Controller
{
    public function index()
    {
        $tasks = TurnaroundTask::with(['assignment.flight', 'assignment.gate', 'assignedEmployee'])
            ->orderBy('scheduled_start', 'asc')
            ->get();
        
        return response()->json(['data' => $tasks]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'assignment_id' => 'required|exists:flight_gate_assignments,assignment_id',
            'task_type' => 'required|in:Fueling,Catering,Baggage_Load,Baggage_Unload,Cleaning',
            'description' => 'nullable|string|max:150',
            'status' => 'required|in:Pending,In Progress,Completed,Delayed',
            'scheduled_start' => 'required|date',
            'assigned_employee_id' => 'nullable|exists:employees,employee_id',
            'notes' => 'nullable|string',
        ]);

        $task = TurnaroundTask::create($validated);
        $task->load(['assignment.flight', 'assignedEmployee']);

        return response()->json($task, 201);
    }

    public function show(string $id)
    {
        $task = TurnaroundTask::with(['assignment.flight', 'assignment.gate', 'assignedEmployee'])
            ->findOrFail($id);
        
        return response()->json($task);
    }

    public function update(Request $request, string $id)
    {
        $task = TurnaroundTask::findOrFail($id);
        
        $validated = $request->validate([
            'assignment_id' => 'sometimes|exists:flight_gate_assignments,assignment_id',
            'task_type' => 'sometimes|in:Fueling,Catering,Baggage_Load,Baggage_Unload,Cleaning',
            'description' => 'nullable|string|max:150',
            'status' => 'sometimes|in:Pending,In Progress,Completed,Delayed',
            'scheduled_start' => 'sometimes|date',
            'actual_start' => 'nullable|date',
            'actual_completion' => 'nullable|date',
            'assigned_employee_id' => 'nullable|exists:employees,employee_id',
            'notes' => 'nullable|string',
        ]);

        $task->update($validated);
        $task->load(['assignment.flight', 'assignedEmployee']);

        return response()->json($task);
    }

    public function destroy(string $id)
    {
        $task = TurnaroundTask::findOrFail($id);
        $task->delete();

        return response()->json(['message' => 'Task deleted successfully'], 200);
    }

    public function byAssignment(string $assignment_id)
    {
        $tasks = TurnaroundTask::with(['assignedEmployee'])
            ->where('assignment_id', $assignment_id)
            ->get();
        
        return response()->json(['data' => $tasks]);
    }

    public function updateStatus(Request $request, string $id)
    {
        $task = TurnaroundTask::findOrFail($id);
        $task->status = $request->input('status');
        
        if ($request->input('status') === 'In Progress' && !$task->actual_start) {
            $task->actual_start = now();
        }
        
        if ($request->input('status') === 'Completed') {
            $task->actual_completion = now();
        }
        
        $task->save();
        
        return response()->json(['message' => 'Task status updated', 'task' => $task]);
    }
}
