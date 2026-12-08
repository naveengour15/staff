<?php

namespace App\Models\restaurant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WebEnquiry extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql_restaurant';
    protected $table = 'web_enquiries';

    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
       'restaurant_name',
        'phone',
        'otp',
        'otp_verify',
        'current_step',        
        'restaurant_type',
        'address',
        'city',        
        'state',
        'pincode',
        'gstin',
        'pan_number',
        'logo',
        'payment_qr',
        'restaurant_photo',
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
        'system_type',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];


}
