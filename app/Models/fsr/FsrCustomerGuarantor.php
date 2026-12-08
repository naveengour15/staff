<?php

namespace App\Models\fsr;

use Illuminate\Database\Eloquent\Model;

class FsrCustomerGuarantor extends Model
{
    protected $table = 'fsr_customer_guarantors';

    protected $fillable = [
        'refrensh_id',
        'customer_id',
        'guarantor_mobile',
        'guarantor_name',
        'status',
    ];

    function cusotmer()
    {
        return $this->belongsTo(FsrCustomer::class, 'customer_id', 'id');
    }
}
