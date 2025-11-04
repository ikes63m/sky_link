<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Aircraft extends Model
{
    use HasUuids;
    
    protected $primaryKey = 'aircraft_id';
    protected $keyType = 'string';
    public $incrementing = false;
    
    protected $fillable = [
        'iata_code',
        'model_name',
        'max_passenger_capacity',
        'max_fuel_liters',
        'last_service_date',
    ];
    
    protected $casts = [
        'last_service_date' => 'date',
        'max_passenger_capacity' => 'integer',
        'max_fuel_liters' => 'integer',
    ];
    
    public function flights()
    {
        return $this->hasMany(Flight::class, 'aircraft_id');
    }
}
