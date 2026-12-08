<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;

class EcomTenantWhatsappSetting extends Model
{
    protected $connection = 'mysql_electronic';
    protected $table = 'ecom_tenant_whatsapp_settings';

    protected $fillable = [
        'tenant_id',
        'template_id',
        'status',
    ];

    public function tenant()
{
    return $this->belongsTo(EcomTenant::class);
}

public function template()
{
    return $this->belongsTo(WhatsAppTemplateSetting::class, 'template_id');
}

  
}
