<?php

namespace App\Models\quiz;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use Notifiable;

    
    protected $connection = 'mysql_quiz'; 
    protected $table = 'users';

    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'password',
        'mobile',
        'login_method',
        'role',
        'role_id',
        'manual_module_access',
        'department_access',
        'is_active',
        'can_login',
        'otp_enabled',
        'session_token',
        'last_login_at',
        'email_verified_at'
    ];


    protected $hidden = [
        'password',
        'remember_token',
        'session_token',
    ];

    
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }   

    public function isAllowedToLogin(): bool
    {
        return $this->is_active && $this->can_login;
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'superadmin']);
    }


    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
}