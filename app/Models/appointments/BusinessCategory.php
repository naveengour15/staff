<?php

namespace App\Models\appointments;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusinessCategory extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql_appointments';
    protected $table = 'business_categories';

    protected $fillable = [
        'name',
        'image',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role',
    ];

    public function businessTypes(): HasMany
    {
        return $this->hasMany(BusinessType::class);
    }
    
}