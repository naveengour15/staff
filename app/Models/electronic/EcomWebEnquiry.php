<?php

namespace App\Models\electronic;
use Illuminate\Database\Eloquent\Model;

class EcomWebEnquiry extends Model
{   
    
    protected $connection = 'mysql_electronic';
    protected $table = 'web_inquirys'; // explicitly set table name if it doesn’t follow Laravel convention

    protected $fillable = [
        'name',
        'phone',
        'shop',
        'city',
        'address',
        'instagram_id',
        'google_email',
        'gstin',
        'pincode',
        'state',
        'pan_number',
        'logo',
        'payment_qr',
        'shop_photo',
        'owner_photo',
        'facebook_id',
        'website_theme',
        'domain',
        'category_name',
        'brand_name',
        'category_id',
        'brand_id',
        'brands',
        'inquiry_status',
        'otp',
        'otp_verify',
         'current_step',
        'twitter_id',
        'youtube_id',
        'website_theme_name',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role'
    ];

    protected $casts = [
        'category_name' => 'array',
        'brand_name' => 'array',
        'category_id' => 'array',
        'brand_id' => 'array',        
        'brands' => 'array',
    ];


    // public function staff()
    // {
    //     return $this->belongsTo(EmployeeRegistration::class, 'updated_by_id');
    // }
}