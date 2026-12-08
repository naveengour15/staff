<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Module extends Model
{
    use SoftDeletes;
    
    protected $table = 'modules';
    protected $fillable = [
        'tenant_id',
        'pannel',
        'name',
        'slug',
        'status',    
    ];

    protected $casts = [

        'created_at' => 'datetime',
        'updated_at' => 'datetime',

    ];
}