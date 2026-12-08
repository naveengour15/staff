<?php

namespace App\Models\restaurant;

use Illuminate\Database\Eloquent\Model;

class ResCommunicationConfig extends Model
{
    protected $connection = 'mysql_restaurant'; 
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