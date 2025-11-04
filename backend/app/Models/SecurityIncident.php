<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class SecurityIncident extends Model
{
    use HasUuids;
    
    protected $primaryKey = 'incident_id';
    protected $keyType = 'string';
    public $incrementing = false;
    
    protected $fillable = [
        'flight_id',
        'gate_id',
        'incident_type',
        'description',
        'severity',
        'reported_time',
        'resolution_status',
        'dispatched_employee_id',
        'resolution_details',
        'retained_data_link',
    ];
    
    protected $casts = [
        'reported_time' => 'datetime',
    ];
    
    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }
    
    public function gate()
    {
        return $this->belongsTo(Gate::class, 'gate_id');
    }
    
    public function dispatchedEmployee()
    {
        return $this->belongsTo(Employee::class, 'dispatched_employee_id');
    }
}
