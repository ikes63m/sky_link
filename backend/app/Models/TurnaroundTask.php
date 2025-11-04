<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class TurnaroundTask extends Model
{
    use HasUuids;
    
    protected $primaryKey = 'task_id';
    protected $keyType = 'string';
    public $incrementing = false;
    
    protected $fillable = [
        'assignment_id',
        'task_type',
        'description',
        'status',
        'scheduled_start',
        'actual_start',
        'actual_completion',
        'assigned_employee_id',
        'notes',
    ];
    
    protected $casts = [
        'scheduled_start' => 'datetime',
        'actual_start' => 'datetime',
        'actual_completion' => 'datetime',
    ];
    
    public function assignment()
    {
        return $this->belongsTo(FlightGateAssignment::class, 'assignment_id');
    }
    
    public function assignedEmployee()
    {
        return $this->belongsTo(Employee::class, 'assigned_employee_id');
    }
}
