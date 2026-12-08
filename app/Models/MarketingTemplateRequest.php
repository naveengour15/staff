<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketingTemplateRequest extends Model
{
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

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function approvedTemplate()
    {
        return $this->hasOne(
            MarketingApproveTemplate::class,
            'marketing_template_requests_id'
        );
    }
}
