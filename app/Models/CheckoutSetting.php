<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CheckoutSetting extends Model
{
     use HasFactory;

    protected $table = 'checkout_settings';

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
        return $this->belongsTo(Tenant::class);
    }
}
