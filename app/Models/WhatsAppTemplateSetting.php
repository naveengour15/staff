<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppTemplateSetting extends Model
{
    
    protected $table = 'whats_app_template_settings';
    protected $fillable = [
        'tenant_id',
        'template_name',
        'template_code',
        'language_code',
        'phone_no',
        'data',
        'description',
        'status',
        'type',
        'average_cost',
    ];

    protected $casts = [
        'data' => 'array',
        'type' => 'string',
       // 'average_cost' => 'decimal:2',
    ];

    public function scopeTenant($query, ?int $tenantId = null)
    {
        return $query->when(!is_null($tenantId), function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId);
        });
    }

    
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }
}