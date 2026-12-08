<?php

namespace App\Models\restaurant;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class User extends  Model
{
    //use SoftDeletes;

     protected $connection = 'mysql_restaurant';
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
    public function tenant()
    {
        if (!empty($this->org_id)) {
            return $this->belongsTo(Tenant::class, 'org_id', 'id');
        }

        return $this->hasOne(Tenant::class, 'user_id', 'id');
    }

    public function updatedReservations()
    {
        return $this->hasMany(TableReservation::class, 'updated_by_id');
    }

    
}
