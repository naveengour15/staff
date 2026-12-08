<?php


namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\electronic\MarketingApproveTemplate;


class MarketingTemplateRequest extends Model
{
    use HasFactory;

    protected $connection = 'mysql_electronic';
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
        return $this->belongsTo(EcomTenant::class);
    }

      public function approvedTemplate()
    {
        return $this->hasOne(
            MarketingApproveTemplate::class,
            'marketing_template_requests_id'
        );
    }
   
}