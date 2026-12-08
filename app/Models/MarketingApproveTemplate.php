<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketingApproveTemplate extends Model
{
   protected $table = 'marketing_approve_templates';

    protected $fillable = [
        'tenant_id',
        'marketing_template_requests_id',
        'name',
        'channel',
        'subject',
        'body',
        'data',
        'wa_template_name',
        'wa_language',
        'type', 
        'average_cost'
        
    ];

        protected $casts = [
        'data' => 'array',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function template()
    {
        return $this->belongsTo(MarketingTemplateRequest::class, 'marketing_template_requests_id');
    }
}
