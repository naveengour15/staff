<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HrBroadcastRead extends Model
{
    protected $table = 'hr_broadcast_reads';

    protected $fillable = [
           'tenant_id',
        'hr_broadcast_id',
        'employee_id',
        'status',
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public function broadcast()
    {
        return $this->belongsTo(HrBroadcast::class, 'hr_broadcast_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
