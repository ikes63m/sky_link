<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class CustomAlert extends Model
{
    use HasUuids;
    
    protected $primaryKey = 'alert_id';
    protected $keyType = 'string';
    public $incrementing = false;
    
    protected $fillable = [
        'created_by_employee_id',
        'alert_type',
        'origin_country',
        'flight_number',
        'minutes_before',
        'message',
        'is_active',
        'triggered_at',
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'minutes_before' => 'integer',
        'triggered_at' => 'datetime',
    ];
    
    public function createdBy()
    {
        return $this->belongsTo(Employee::class, 'created_by_employee_id');
    }
}
