<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'code',
        'head_name',
        'description',
        'is_active',
        'employee_count',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'employee_count' => 'integer',
    ];

    /**
     * Get all employees in this department.
     */
    public function employees()
    {
        return $this->hasMany(Employee::class, 'department', 'name');
    }

    /**
     * Scope for active departments only.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for alphabetical ordering.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('name');
    }

    public function activeEmployees()
    {
        return $this->hasMany(Employee::class)
            ->whereIn('status', [
                'probation',
                'active',
                'notice_period'
            ]);
    }
}
