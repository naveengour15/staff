<?php

namespace App\Models\fsr;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FsrCustomerEmiPending extends Model
{
    use HasFactory;

    protected $table = 'fsr_customer_emi_pendings';

    protected $fillable = [
       'customer_id',
        'customer_name',
        'imei1',
        'imei2',
        'email',
        'mobile',
        'emi_date',
        'paid_date',
        'emi_amount',
        'emi_status',
        'reminder_1',
        'reminder_2',
        'reminder_3',
        'product_type',
        'retailer_name',
        'retailer_mobile'
        
    ];
    
}