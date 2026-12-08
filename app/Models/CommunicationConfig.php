<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommunicationConfig extends Model
{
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