<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Flight extends Model
{
    use HasUuids;
    
    protected $primaryKey = 'flight_id';
    protected $keyType = 'string';
    public $incrementing = false;
    
    protected $fillable = [
        'aircraft_id',
        'airline_code',
        'flight_number',
        'origin_airport_iata',
        'destination_airport_iata',
        'scheduled_departure',
        'actual_arrival',
        'status',
        'current_passenger_count',
    ];
    
    protected $casts = [
        'scheduled_departure' => 'datetime',
        'actual_arrival' => 'datetime',
        'current_passenger_count' => 'integer',
    ];
    
    public function aircraft()
    {
        return $this->belongsTo(Aircraft::class, 'aircraft_id');
    }
    
    public function gateAssignments()
    {
        return $this->hasMany(FlightGateAssignment::class, 'flight_id');
    }
    
    public function passengerManifests()
    {
        return $this->hasMany(PassengerManifest::class, 'flight_id');
    }
    
    public function connectionFlights()
    {
        return $this->hasMany(PassengerManifest::class, 'connection_flight_id');
    }
    
    public function securityIncidents()
    {
        return $this->hasMany(SecurityIncident::class, 'flight_id');
    }
}
