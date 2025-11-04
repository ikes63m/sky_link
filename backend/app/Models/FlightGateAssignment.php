<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class FlightGateAssignment extends Model
{
    use HasUuids;
    
    protected $primaryKey = 'assignment_id';
    protected $keyType = 'string';
    public $incrementing = false;
    
    protected $fillable = [
        'flight_id',
        'gate_id',
        'assigned_start_time',
        'assigned_end_time',
        'is_active',
        'reason_for_change',
        'assigned_by_employee_id',
    ];
    
    protected $casts = [
        'assigned_start_time' => 'datetime',
        'assigned_end_time' => 'datetime',
        'is_active' => 'boolean',
    ];
    
    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }
    
    public function gate()
    {
        return $this->belongsTo(Gate::class, 'gate_id');
    }
    
    public function assignedBy()
    {
        return $this->belongsTo(Employee::class, 'assigned_by_employee_id');
    }
    
    public function turnaroundTasks()
    {
        return $this->hasMany(TurnaroundTask::class, 'assignment_id');
    }
}
