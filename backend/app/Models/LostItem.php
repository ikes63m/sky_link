<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class LostItem extends Model
{
    use HasUuids;
    
    protected $primaryKey = 'lost_item_id';
    protected $keyType = 'string';
    public $incrementing = false;
    
    protected $fillable = [
        'logged_by_employee_id',
        'item_type',
        'flight_number',
        'location',
        'time_found',
        'photo_path',
        'description',
        'status',
        'claiming_passenger_manifest_id',
    ];
    
    protected $casts = [
        'time_found' => 'datetime',
    ];
    
    public function loggedBy()
    {
        return $this->belongsTo(Employee::class, 'logged_by_employee_id');
    }
    
    public function claimingPassenger()
    {
        return $this->belongsTo(PassengerManifest::class, 'claiming_passenger_manifest_id');
    }
}
