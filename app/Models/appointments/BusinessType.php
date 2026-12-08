<?php

namespace App\Models\appointments;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusinessType extends Model
{
    use SoftDeletes;
    
    protected $connection = 'mysql_appointments';
    protected $table = 'business_types';

    protected $fillable = [
        'name',
        'business_category_id',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role',
    ];

    /**
     * Relationship with BusinessCategory
     */
    public function businessCategory()
    {
        return $this->belongsTo(BusinessCategory::class, 'business_category_id');
    }
}