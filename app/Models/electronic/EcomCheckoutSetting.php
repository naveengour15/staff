<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;

class EcomCheckoutSetting extends Model
{
     protected $connection = 'mysql_electronic';
     protected $table = 'ecom_checkout_setting';

    protected $fillable = [
        'tenant_id',
        'store_purchase',
        'cash',
        'cod',
        'book_now',
        'emi',
       
    ];
    public function tenant()
    {
        return $this->belongsTo(EcomTenant::class);
    }
}
