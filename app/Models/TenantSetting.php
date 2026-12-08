<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantSetting extends Model
{
   protected $fillable = [
        'tenant_id',
        'offer_letter',
        'salary_slip',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
