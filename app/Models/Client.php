<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Client extends Model
{
    use SoftDeletes;
    
     protected $table = 'clients';

      protected $fillable = [
        'tenant_id',
        'mobile',
        'shop_name',
        'full_name',
        'username',
        'password',
        'email',
        'address',
        'city_id',
        'state_id',
        'country_id',
        'pincode',
        'status',
        'updated_by_id',
        'updated_by_role',
    ];

    public function contacts()
    {
        return $this->hasMany(ClientContact::class, 'client_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
}
