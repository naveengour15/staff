<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PjpActionTrail extends Model
{
   use HasFactory;

    protected $table = 'pjp_action_trails';

    protected $fillable = [
        'tenant_id',
        'pjp_month_id',
        'table_name',
        'action',
        'updated_by',
        'updated_by_name',
        'updated_by_role_id',
        'old_details',
        'details',
    ];

    /**
     * Cast JSON fields automatically
     */
    protected $casts = [
        'old_details' => 'array',
        'details' => 'array',
    ];

    /**
     * Relation: PJP Month
     */
    public function pjpMonth()
    {
        return $this->belongsTo(PjpMonth::class, 'pjp_month_id');
    }


     
    public function adminUser()
    {
        return $this->belongsTo(AdminUser::class, 'updated_by');
    }
}
