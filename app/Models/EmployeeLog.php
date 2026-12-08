<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeLog extends Model
{
    protected $fillable = [
           'tenant_id',
        'employee_id',
        'updated_by',
        'updated_by_type',
        'old_data',
        'new_data'
    ];
}
