<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    protected $fillable = [
           'tenant_id',
        'title',
        'from_date',
        'to_date',
        'description',
        'status',
        'updated_by',
    ];

    
}
