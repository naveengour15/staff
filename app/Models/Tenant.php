<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
     protected $fillable = [
        'user_id',
        'bdm_id',
        'name',
        'slug',
        'domain',
        'sub_domain',
        'prefix',
        'email',
        'phone',
        'logo',
        'pan_number',
        'gstin',
        'is_gst',
        'address',
        'latitude',
        'longitude',
        'address1',
        'landmark',
        'pincode',
        'city',
        'state',
        'website',
        'qr_code',
        'status',
        'system_type',
        'online_status',
        'payment_option',
        'store_status',
        'css_theme',
        'theme',
        'qr_theme',
        'menu_theme',
        'website_color_theme',
        'favicon',
        'dark_logo',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'open_time',
        'close_time',
        'off_day',
        'paid',
        'half_day_time',
        'full_day_time',
        'max_paid_leave_apply',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role',
        'gateway_charges',
        'gateway_charges_status',
    ];

    protected $casts = [
        'is_gst'     => 'boolean',
        'css_theme'  => 'array',
    ];


    public function inquiries()
    {
        return $this->hasOne(AllWebInquiry::class, 'tenant_id', 'id');
    }

    public function users()
    {
         return $this->belongsTo(AdminUser::class, 'user_id');
    }

    public function employee()
    {
        return $this->hasOne(Employee::class, 'tenant_id', 'id');
    }

    public function latestBilling()
{
    return $this->hasOne(Billing::class, 'tenant_id', 'id')
                ->latestOfMany();
}

    public function setting()
    {
        return $this->hasOne(TenantSetting::class, 'tenant_id', 'id');
    }
}
