<?php

namespace App\Models\restaurant;


use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
  protected $connection = 'mysql_restaurant'; // ✅ restaurant DB use karega
    protected $table = 'tenants';

    // protected $fillable = [
    //     'id',
    //     'name',
    //     'phone',
    //     'bdm_id',
    //     'status',
        
    // ];


      protected $fillable = [
        'parent_id',
        'user_id',
        'bdm_id',
        'name',
        'slug',
        'domain',
        'sub_domain',
        'prefix',
        'email',
        'phone',
        'logo',
        'pan_number',
        'gstin', 
        'is_gst',
        'address',
        'address1',
        'landmark', 
        'pincode', 
        'city', 
        'state',
        'website',
        'qr_code',
        'status',
        'system_type',
        'online_status',
        'css_theme',
        'theme',
        'qr_theme',
        'menu_theme',
        'website_color_theme',
        'favicon',
        'dark_logo',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'store_status',
        'payment_option',
        'open_time',
        'close_time',
        'off_day', 
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
        'gateway_charges',
        'gateway_charges_status',
    ];

    protected $casts = [
        'is_gst' => 'boolean',
        'css_theme' => 'array',
    ];

      public function billings()
  {
      return $this->hasMany(Billing::class, 'tenant_id');
  }

  public function latestBilling()
  {
      return $this->hasOne(Billing::class, 'tenant_id')->latestOfMany();
  }

  public function getBusinessTypeAttribute()
{
    if ($this->getConnectionName() == 'mysql_restaurant') {
        return 'Restaurant';
    }

    // if ($this->getConnectionName() == 'mysql_expense') {
    //     return 'Expense Manager';
    // }

    return 'Unknown';
}

 // Optional: Define any relationships (assuming a tenant belongs to a user)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
