<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class PassengerManifest extends Model
{
    use HasUuids;
    
    protected $primaryKey = 'passenger_manifest_id';
    protected $keyType = 'string';
    public $incrementing = false;
    
    protected $fillable = [
        'flight_id',
        'ticket_number',
        'first_name',
        'last_name',
        'seat_number',
        'check_in_time',
        'security_status',
        'baggage_tag_number',
        'connection_flight_id',
        'is_tight_connection',
    ];
    
    protected $casts = [
        'check_in_time' => 'datetime',
        'is_tight_connection' => 'boolean',
    ];
    
    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }
    
    public function connectionFlight()
    {
        return $this->belongsTo(Flight::class, 'connection_flight_id');
    }
}
