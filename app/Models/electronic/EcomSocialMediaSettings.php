<?php

namespace App\Models\electronic;


use Illuminate\Database\Eloquent\Model;

class EcomSocialMediaSettings extends Model
{
     protected $connection = 'mysql_electronic';
    protected $table = 'ecom_social_media_settings';

    protected $fillable = [
        'tenant_id',
        'mail_host',
        'mail_port',
        'mail_user_name',
        'mail_password',
        'mail_encription_type',
        'mail_from_name',
        'mail_limit',
        'mail_status',

        'whatsapp_api_url',
        'whatsapp_api_key',
        'whatsapp_bussiness_number',
        'whatsapp_phone_id',
        'whatsapp_limit',
        'whatsapp_status',

        'sms_api_key',
        'sms_sender_id',
        'sms_entity_id',
        'sms_template_id',
        'sms_route',
        'sms_channel',
        'sms_DCS',
        'sms_flash_sms',
        'sms_limit',
        'sms_status',
        
        'gateway_charges',
        'gateway_charges_status'
    ];

    public function tenant()
    {
        return $this->belongsTo(EcomTenant::class);
    }
}
