<?php

namespace App\Models\fsr;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class FsrNewClient extends Model
{
    use SoftDeletes;
    protected $table = 'fsr_new_clients';
    protected $fillable = [
        'tenant_id',
        'role_id',
        'role_name',
        'fullname',
        'email',
        'mobile',
        'company_name',
        'address1',
        'address2',
        'city_name',
        'state_name',
        'country_name',
        'channel_client_id',
        'fsr_user_id',
        'fl_balance',
        'antitheft_balance',
        'apple_balance',
        'fl_plus_balance', 
        'channel_user_id',
        'channel_fullname',
        'channel_role_name',
        'channel_fl_balance',
        'channel_antitheft_balance',
        'channel_apple_balance',
        'channel_fl_plus_balance',
        'created_by',
        'updated_by',
        'deleted_by',
        'status'
    ];

    function role()
    {
        return $this->belongsTo(FsrClientRole::class, 'role_id', 'id');
    }
}
