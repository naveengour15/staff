<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PjpMonthDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pjp_month_details';

    protected $fillable = [
        'pjp_month_id',
        'tenant_id',
        'employees_id',
        'date',
        'location',
        'remark',
        'action',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function month()
    {
        return $this->belongsTo(PjpMonth::class, 'pjp_month_id');
    }

    
    public function trail()
    {
        return $this->belongsTo(PjpMonthDetailTrail::class, 'pjp_month_detail_id');
    }
}
?>
