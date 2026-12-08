<?php

namespace App\Models\restaurant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RestaurantWhatsAppTemplateSetting extends Model
{
    use HasFactory, SoftDeletes;
    protected $connection = 'mysql_restaurant'; 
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
       // 'average_cost' => 'decimal:2',
    ];
}