<?php

namespace App\Models\quiz;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $connection = 'mysql_quiz'; 
    protected $table = 'users';

    protected $fillable = [
         'tenant_id', 'name', 'slug', 'base_template', 'description', 'requires_2fa', 'permissions',
    ];

    protected $casts = [
        'permissions' => 'array',
        'requires_2fa' => 'boolean',
    ];
}
