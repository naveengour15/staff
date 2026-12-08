<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;

class MarketingApproveTemplate extends Model
{
    protected $connection = 'mysql_electronic';
    protected $table = 'marketing_approve_templates';

    protected $fillable = [
        'tenant_id',
        'marketing_template_requests_id',
        'name',
        'channel',
        'subject',
        'body',
        'wa_template_name',
        'wa_language',
        'data',
        'type', 
        'average_cost'
        
    ];
    protected $casts = [
    'data' => 'array',
   ];

     public function tenant()
    {
        return $this->belongsTo(EcomTenant::class);
    }

        public function template()
    {
        return $this->belongsTo(MarketingTemplateRequest::class, 'marketing_template_requests_id');
    }
}
