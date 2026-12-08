<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TodayVisit extends Model
{
    protected $fillable = [
        'tenant_id',
        'staff_id',
        'shopname',
        'mobile_number',
        'short_note',
        'photo_path',
        'latitude',
        'longitude',
        'address'
    ];

     protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    public function staff()
    {
        return $this->belongsTo(Employee::class, 'staff_id');
    }
}
