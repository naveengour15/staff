<?php

namespace App\Models\appointments;

use Illuminate\Database\Eloquent\Model;
use App\Models\chaloonline\EmployeeRegistration;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model
{
     use SoftDeletes;
      protected $connection = 'mysql_appointments';
    // Table name (optional if it matches the plural form of the model name)
    protected $table = 'tenants';

    // Primary key (optional if the default is 'id')
    protected $primaryKey = 'id';

    // Fillable fields to allow mass assignment
    protected $fillable = [
        'parent_id',
        'user_id',
        'bdm_id',
        'business_type_id',
        'business_category_id',
        'system_type',
        'name',
        'tagline',
        'slug',
        'domain',
        'sub_domain',
        'prefix',
        'email',
        'phone',
        'whatsapp_number',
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
        'google_map_link',
        'hero_headline',
        'hero_subline',
        'primary_cta_text',
        'secondary_cta_text',
        'hero_background_image',
        'established_year',
        'qr_code',
        'status',
        'online_status',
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
        'store_status',
         'payment_option',
        'open_time',
        'close_time',
        'off_day', 
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
        'updated_by_role',
        'gateway_charges',
        'gateway_charges_status',
    ];

    protected $casts = [
        'is_gst' => 'boolean',
        'css_theme' => 'array',
    ];

    // Optional: Define any relationships (assuming a tenant belongs to a user)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class, 'tenant_id');
    }

    public function customers()
    {
        return $this->hasMany(Customer::class, 'tenant_id');
    }

    // Business Type Relationship
    public function businessType()
    {
        return $this->belongsTo(BusinessType::class, 'business_type_id');
    }

    // Business Category Relationship
    public function businessCategory()
    {
        return $this->belongsTo(BusinessCategory::class, 'business_category_id');
    }

    // public function orderTransactions()
    // {
    //     return $this->hasMany(OrderTransaction::class, 'tenant_id');
    // }

    public function latestBilling()
    {
        return $this->hasOne(Billing::class, 'tenant_id', 'id')->latestOfMany(); // latest record automatically
    }

    

    
}
