<?php

namespace App\Models\servicecenter;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\State;
use App\Models\City;

class ServiceCenter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'service_center_code',
        'service_center_name',
        'owner_name',
        'mobile_no',
        'email',
        'state',
        'city',
        'address',
        'password',
        'service_center_type',
        'service_center_for',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
        'service_center_for' => 'array',
    ];
     // State Relation
    public function stateData()
    {
        return $this->belongsTo(State::class, 'state', 'id');
    }

    // City Relation
    public function cityData()
    {
        return $this->belongsTo(City::class, 'city', 'id');
    }
    public function engineers()
    {
        return $this->hasMany(ServiceCenterStaff::class, 'service_center_id');
    }

    public function tickets()
    {
        return $this->hasMany(ServiceTicket::class, 'service_center_id');
    }

    
}
