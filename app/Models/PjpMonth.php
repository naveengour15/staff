<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PjpMonth extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pjp_month';

    protected $fillable = [
        'tenant_id',
        'employees_id',
        'month',
        'status',
        'reject_reason',
    ];

    public function details()
    {
        return $this->hasMany(PjpMonthDetail::class, 'pjp_month_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employees_id');
    }

    public function trails()
    {
        return $this->hasMany(PjpMonthDetailTrail::class, 'pjp_month_id')->orderBy('created_at', 'desc');
    }
}
?>
