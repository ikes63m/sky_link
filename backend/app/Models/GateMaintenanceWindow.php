<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class GateMaintenanceWindow extends Model
{
    use HasUuids;
    
    protected $primaryKey = 'maintenance_id';
    protected $keyType = 'string';
    public $incrementing = false;
    
    protected $fillable = [
        'gate_id',
        'reported_by_employee_id',
        'reason',
        'start_time',
        'end_time',
    ];
    
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];
    
    public function gate()
    {
        return $this->belongsTo(Gate::class, 'gate_id');
    }
    
    public function reportedBy()
    {
        return $this->belongsTo(Employee::class, 'reported_by_employee_id');
    }
}
