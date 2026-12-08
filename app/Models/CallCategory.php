<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CallCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'call_categories';

    protected $fillable = [
        'tenant_id',
        'name',
        'description',
        'status',
    ];
}
