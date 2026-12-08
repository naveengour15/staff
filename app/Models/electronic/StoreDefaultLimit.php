<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreDefaultLimit extends Model
{   
    protected $connection = 'mysql_electronic';
    protected $table = 'store_default_limit';
 
    use HasFactory;
    protected $fillable = [
        'mail_limit',
        'whatsapp_limit',
        'sms_limit',
        'payment_gateway_charge',
    ];
}