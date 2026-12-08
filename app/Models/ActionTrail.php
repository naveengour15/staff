<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActionTrail extends Model
{
    use HasFactory;

    protected $table = 'action_trails';

    protected $fillable = [
        'tenant_id',

        'table_name',

        'reference_id',

        'action',

        'updated_by',

        'updated_by_role_id',

        'old_details',

        'details',

        'status',
    ];

    protected $casts = [
      'old_details' => 'array',
        'details' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(AdminUser::class, 'updated_by');
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }
}