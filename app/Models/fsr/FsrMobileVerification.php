<?php

namespace App\Models\fsr;

use Illuminate\Database\Eloquent\Model;

class FsrMobileVerification extends Model
{
    protected $table = 'fsr_mobile_verification';
    protected $fillable = [
        'mobile_number', 
        'otp',
        'token',
        'created_by',
        'updated_by',
    ];

}