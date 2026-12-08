<?php

namespace App\Models\restaurant;

use Illuminate\Database\Eloquent\Model;

class RestaurantTenantWhatsappSetting extends Model
{
  protected $connection = 'mysql_restaurant';
  protected $table = 'tenant_whatsapp_settings';
  protected $fillable = [
    'tenant_id',
    'template_id',
    'status',
  ];

}
