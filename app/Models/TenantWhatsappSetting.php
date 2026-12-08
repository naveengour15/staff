<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantWhatsappSetting extends Model
{
    protected $table = 'tenant_whatsapp_settings';

    protected $fillable = [
        'tenant_id',
        'template_id',
        'status',
    ];

    /**
     * Tenant Relation
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Template Relation
     */
    public function template()
    {
        return $this->belongsTo(WhatsAppTemplateSetting::class, 'template_id');
    }
}