<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class EcomPlanDetails extends Model
{
    use HasFactory, SoftDeletes;
       
    protected $connection = 'mysql_electronic';
    protected $table = 'ecom_plan_details';

    protected $fillable = [
        'keypoint',
         'plan_detail_type',
        'plan_detail',
    ];

    protected $casts = [
        'plan_detail' => 'array',
    ];

}
