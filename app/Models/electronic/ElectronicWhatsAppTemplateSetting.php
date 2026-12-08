<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;

class ElectronicWhatsAppTemplateSetting extends Model
{
    protected $connection = 'mysql_electronic';
    protected $table = 'whats_app_template_settings'; 

    protected $fillable = [
        'template_code',
        'template_name',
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
    ];

    
}