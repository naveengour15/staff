<?php

namespace App\Models\appointments;

use Illuminate\Database\Eloquent\Model;

class AppointmentTenantWhatsappSettings extends Model
{
  protected $connection = 'mysql_appointments';
  protected $table = 'tenant_whatsapp_settings';
  protected $fillable = [
    'tenant_id',
    'template_id',
    'status',
  ];
}
