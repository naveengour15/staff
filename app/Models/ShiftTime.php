<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShiftTime extends Model
{
    use HasFactory;

    protected $table = 'shift_times';

    protected $fillable = [
         'tenant_id',
        'name',
        'start_time',
        'end_time',
        'description',
        'status',
        'updated_by',
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time'   => 'datetime:H:i',
        'status'     => 'boolean',
    ];

    // 🔗 Relationship (who updated the shift)
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // 🔥 Scope for active shifts
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

     
  //Shift → Many Employees
    public function employees()
    {
        return $this->hasMany(Employee::class, 'shift_time_id');
    }

   

}
