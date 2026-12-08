<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;

class PosPlan extends Model
{
    
    protected $connection = 'mysql_electronic';
    protected $table = 'pos_plans';

    protected $fillable = [
        'plan_name',
        'price',
        'offer_price',
        'validity_days',
        'extra_days',
        'sms',
        'whatsapp',
        'email',
        'view_for',
        'status',
        'create_by',
        'update_by',
    ];
}