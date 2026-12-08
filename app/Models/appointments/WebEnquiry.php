<?php

namespace App\Models\appointments;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WebEnquiry extends Model
{
    use HasFactory, SoftDeletes;
    protected $connection = 'mysql_appointments';
    protected $table = 'web_enquiries';

    protected $fillable = [
        'name',
        'business_name',
        'business_type_id',
        'business_category_id',
        'system_type',
        'phone',
        'otp',
        'otp_verify',
        'current_step',
        'city',
        'address',
        'state',
        'pincode',
        'gstin',
        'pan_number',
        'logo',
        'payment_qr',
        'business_photo',
        'owner_photo',
        'google_email',
        'instagram_id',
        'twitter_id',
        'youtube_id',
        'facebook_id',
        'website_color_theme',
        'website_theme_name',
        'domain',
        'inquiry_status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

    protected $casts = [
        'current_step' => 'integer',
        'updated_by_id' => 'integer',
        'updated_by_role_id' => 'integer',
    ];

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
}