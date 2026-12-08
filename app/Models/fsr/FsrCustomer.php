<?php

namespace App\Models\fsr;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FsrCustomer extends Model
{
    use HasFactory;

    protected $table = 'fsr_customers';

    protected $fillable = [
        'customer_id',
        'customer_name',
        'mobile',
        'whatsapp',
        'email',
        'product_type',
        'imei1',
        'imei2',
        'serial_number',
        'city',
        'guarantor_name',
        'guarantor_mobile',
        'profile_photo',
        'signature_photo',
        'tax_identity1_front_photo',
        'tax_identity1_back_photo',
        'tax_identity2_front_photo',
        'tax_identity2_back_photo',
        'status',
        'token',
    ];
}