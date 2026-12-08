<?php

namespace App\Models\appointments;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use SoftDeletes;
     protected $connection = 'mysql_appointments';
    protected $table = 'brands';

    protected $fillable = [
        'tenant_id',
        'brand_name',
        'image',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

    protected $casts = [
        'tenant_id' => 'integer',
        'updated_by_id' => 'integer',
        'updated_by_role_id' => 'integer',
    ];
}