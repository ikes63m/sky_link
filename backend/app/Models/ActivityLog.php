<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'activity_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'action',
        'entity_type',
        'entity_id',
        'caused_by_employee_id',
        'ip_address',
        'description',
        'changes',
    ];

    protected $casts = [
        'changes' => 'array',
    ];
}




