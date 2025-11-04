<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Employee extends Model
{
    use HasUuids;
    
    protected $primaryKey = 'employee_id';
    protected $keyType = 'string';
    public $incrementing = false;
    
    protected $fillable = [
        'first_name',
        'last_name',
        'department',
        'job_title',
        'contact_phone',
        'is_active',
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
    ];
    
    public function gateAssignments()
    {
        return $this->hasMany(FlightGateAssignment::class, 'assigned_by_employee_id');
    }
    
    public function turnaroundTasks()
    {
        return $this->hasMany(TurnaroundTask::class, 'assigned_employee_id');
    }
    
    public function securityIncidents()
    {
        return $this->hasMany(SecurityIncident::class, 'dispatched_employee_id');
    }
}
