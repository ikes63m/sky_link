<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Gate extends Model
{
    use HasUuids;
    
    protected $primaryKey = 'gate_id';
    protected $keyType = 'string';
    public $incrementing = false;
    
    protected $fillable = [
        'terminal_code',
        'gate_number',
        'max_aircraft_size',
        'is_operational',
        'notes',
    ];
    
    protected $casts = [
        'is_operational' => 'boolean',
    ];
    
    public function gateAssignments()
    {
        return $this->hasMany(FlightGateAssignment::class, 'gate_id');
    }
    
    public function securityIncidents()
    {
        return $this->hasMany(SecurityIncident::class, 'gate_id');
    }
    
    public function maintenanceWindows()
    {
        return $this->hasMany(GateMaintenanceWindow::class, 'gate_id');
    }
}
