<?php

namespace App\Models\appointments;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreDefaultLimit extends Model
{   
    protected $connection = 'mysql_appointments';
    protected $table = 'store_default_limit';
 
    use HasFactory;
    protected $fillable = [
        'mail_limit',
        'whatsapp_limit',
        'sms_limit',
        'payment_gateway_charge',
    ];
}