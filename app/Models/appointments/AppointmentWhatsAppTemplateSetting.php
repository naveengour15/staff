<?php

namespace App\Models\appointments;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class AppointmentWhatsAppTemplateSetting extends Model
{
      use SoftDeletes;
     protected $connection = 'mysql_appointments';
     protected $table = 'whats_app_template_settings';

      protected $fillable = [
        'template_name',
        'template_code',
        'language_code',
        'phone_no',
        'data',
        'description',
        'status',
        'type',
        'average_cost',
    ];

    protected $casts = [
        'data' => 'array',
        'type' => 'string',
     //   'average_cost' => 'decimal:2',
    ];
    
}
