<?php

namespace App\Models\appointments;

use Illuminate\Database\Eloquent\Model;

class AppointmentCommunicationConfig extends Model
{
    protected $connection = 'mysql_appointments';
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