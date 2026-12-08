<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class FsrClients extends Model
{
    use SoftDeletes;
     protected $fillable = [
        'tenant_id',
        'user_id',
        'master_distributor',
        'national_distributor',
        'zonal_distributor',
        'super_distributor',
        'super_distributor_name',
        'distributor_name',
        'retailer',
        'mini_retailer',
        'shop_name',
        'mobile',
        'email',
        'address_1',
        'address_2',
        'city_id',
        'city',
        'state_id',
        'state',
        'postal_code',
        'fl_credit',
        'fl_return',
        'fl_debit',
        'fl_activation',
        'fl_balance',
        'apple_credit',
        'apple_return',
        'apple_debit',
        'apple_activation',
        'apple_balance',
        'uninstall',
        'inactive',
        'status',
        'install',
        'total_uninstall',
        'total_inactive',
        'total_install',
        'total_balance',
        'updated_by',
        'client_type',
    ];

}
