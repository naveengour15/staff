<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PjpMonthDetailTrail extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pjp_month_detail_trails';

    protected $fillable = [
        'pjp_month_id',
        'pjp_month_detail_id',
        'tenant_id',
        'employees_id',
        'date',
        'location',
        'remark',
        'action',
        'updated_by',
    ];
    

    protected $casts = [
        'date' => 'date',
    ];

    public function month()
    {
        return $this->belongsTo(PjpMonth::class, 'pjp_month_id');
    }

    public function detail()
    {
        return $this->belongsTo(PjpMonthDetail::class, 'pjp_month_detail_id');
    }
}
?>
