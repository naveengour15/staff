<?php

namespace App\Models\servicecenter;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceCenterStaff extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'service_center_staff';

    protected $fillable = [
        'tenant_id',
        'service_center_id',
        'staff_code',
        'full_name',
        'mobile_no',
        'email',
        'designation',
        'specialization',
        'password',
        'status',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function serviceCenter()
    {
        return $this->belongsTo(ServiceCenter::class);
    }

    public function isAllowedToLogin()
    {
        return $this->status === 'active';
    }
}