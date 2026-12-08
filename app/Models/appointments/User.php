<?php

namespace App\Models\appointments;

use Illuminate\Database\Eloquent\Model;


class User extends Model
{


      protected $connection = 'mysql_appointments';
          protected $table = 'users';
 
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'mobile_number',
        'email',
        'password',
        'org_id',
        'fcm_token',
        'tenant_id',
        'role_id',
        'status'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    // public function tenant()
    // {
    //     if (!empty($this->org_id)) {
    //         return $this->belongsTo(Tenant::class, 'org_id', 'id');
    //     }

    //     return $this->hasOne(Tenant::class, 'user_id', 'id');
    // }


        public function tenant()
    {
        if (!empty($this->tenant_id)) {
            return $this->belongsTo(Tenant::class, 'tenant_id', 'id');
        }

        if (!empty($this->org_id)) {
            return $this->belongsTo(Tenant::class, 'org_id', 'id');
        }

        return $this->hasOne(Tenant::class, 'user_id', 'id');
    }

    

    


    
}
