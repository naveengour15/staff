<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EcomTenant extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql_electronic';
    // Table name (optional if it matches the plural form of the model name)
    protected $table = 'ecom_tenants';

    // Primary key (optional if the default is 'id')
    protected $primaryKey = 'id';

    // Fillable fields to allow mass assignment
    protected $fillable = [
        'user_id',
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
        'landmark', 
        'pincode', 
        'city', 
        'state',
        'website',
        'qr_code',
        'status',
        'pos_status',
        'css_theme',
        'theme',
        'favicon',
        'dark_logo',
        'seo_title',
        'seo_description',
        'seo_keywords',
         'payment_option',
        'store_status',
        'updated_by_id',
        'updated_by_name',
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
    public function billings()
    {
        return $this->hasMany(EcomBilling::class, 'tenant_id', 'id');
    }
    
    public function latestBilling()
    {
        return $this->hasOne(EcomBilling::class, 'tenant_id', 'id')
                    ->latestOfMany(); // latest record automatically
    }

}
