<?php

namespace App\Models\appointments;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppointmentPlan extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql_appointments';
    protected $table = 'plans';

    protected $fillable = [
        'business_category_id',
        'business_type_id',
        'plan_name',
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

     // Business Category Relationship
    // public function businessCategory()
    // {
    //     return $this->belongsTo(BusinessCategory::class, 'business_category_id');
    // }

    // // Business Type Relationship
    // public function businessType()
    // {
    //     return $this->belongsTo(BusinessType::class, 'business_type_id');
    // }

}