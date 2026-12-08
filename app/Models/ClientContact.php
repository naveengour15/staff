<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class ClientContact extends Model
{
    use SoftDeletes;
    
    protected $table = 'client_contacts';
    protected $fillable = [

        'tenant_id',
        'client_id',
        'name',
        'mobile',
        'status',
        'updated_by_id',
        'updated_by_role',

    ];
}
