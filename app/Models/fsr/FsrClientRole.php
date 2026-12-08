<?php

namespace App\Models\fsr;

use Illuminate\Database\Eloquent\Model;

class FsrClientRole extends Model
{
    protected $table = 'fsr_client_role';
    protected $fillable = [
        'role_name',
        'role_description',
        'role_status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];
}
