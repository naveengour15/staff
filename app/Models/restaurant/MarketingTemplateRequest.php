<?php

namespace App\Models\restaurant;

use Illuminate\Database\Eloquent\Model;

class MarketingTemplateRequest extends Model
{
     protected $connection = 'mysql_restaurant'; 
     protected $table = 'marketing_template_requests';

    protected $fillable = [
        'tenant_id',
        'template_name',
        'category',
        'template_message',
        'language',
        'additional_notes',
        'status',
        'admin_remark',
        'reviewed_at',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

     public function approvedTemplate()
    {
        return $this->hasOne(
            MarketingApproveTemplate::class,
            'marketing_template_requests_id'
        );
    }
}
