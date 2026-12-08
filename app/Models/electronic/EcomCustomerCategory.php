<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EcomCustomerCategory extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql_electronic';
    protected $table = 'ecom_customer_categories';

    protected $fillable = [
        'tenant_id',
        'name',
        'slug',
        'description',
        'status',
    ];

    public function customers()
    {
        return $this->hasMany(EcomCustomer::class, 'category_id');
    }
}
