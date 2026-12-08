<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plan extends Model
{
    use SoftDeletes;

    protected $table = 'plans';

    protected $fillable = [
        'plan_name',
        'plan_for',
        'monthly_plan_price',
        'monthly_offer_price',
        'quarterly_plan_price',
        'quarterly_offer_price',
        'annually_plan_price',
        'annually_offer_price',
        'sms',
        'email',
        'whatsapp',
        'plan_services',
        'status',
    ];

    protected $casts = [
        'plan_services' => 'array',
        'monthly_plan_price' => 'decimal:2',
        'monthly_offer_price' => 'decimal:2',
        'quarterly_plan_price' => 'decimal:2',
        'quarterly_offer_price' => 'decimal:2',
        'annually_plan_price' => 'decimal:2',
        'annually_offer_price' => 'decimal:2',
    ];

}