<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;

class EcomCommunicationConfig extends Model
{
    protected $connection = 'mysql_electronic';
    protected $table = 'communication_configs';
    protected $fillable = [
        'tenant_id',
        'type',
        'provider',
        'config',
        'is_active',
    ];

    protected $casts = [
        'config' => 'array',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}