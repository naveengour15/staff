<?php

namespace App\Models\appointments;

use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
      protected $connection = 'mysql_appointments';
    protected $table = 'themes';

    protected $fillable = [
        'name',
        'theme_type',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];
}