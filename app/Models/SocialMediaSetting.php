<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SocialMediaSetting extends Model
{
    use HasFactory;

    protected $table = 'social_media_settings';

    protected $fillable = [

        'tenant_id',

        // Mail
        'mail_host',
        'mail_port',
        'mail_user_name',
        'mail_password',
        'mail_encription_type',
        'mail_from_name',
        'mail_limit',
        'mail_status',

        // WhatsApp
        'whatsapp_api_url',
        'whatsapp_api_key',
        'whatsapp_bussiness_number',
        'whatsapp_phone_id',
        'whatsapp_limit',
        'whatsapp_status',

        // SMS
        'sms_limit',
        'sms_status',

        // Gateway
        'gateway_charges',
        'gateway_charges_status',
    ];

      public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
