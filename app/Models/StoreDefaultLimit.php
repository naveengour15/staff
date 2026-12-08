<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreDefaultLimit extends Model
{   
    protected $table = 'store_default_limit';
 
    use HasFactory;
    protected $fillable = [
        'mail_limit',
        'whatsapp_limit',
        'sms_limit',
        'payment_gateway_charge',
    ];
}