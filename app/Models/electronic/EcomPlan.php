<?php
 

namespace App\Models\electronic;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
class EcomPlan extends Model
{
     use HasFactory, SoftDeletes;
     
    protected $connection = 'mysql_electronic';
    protected $table = 'ecom_plan';
 
    protected $fillable = [
        'plan_name',
        'plan_type',
        'plan_for',  
        'monthly_plan_price',    
        'monthly_offer_price',    
        'annually_plan_price',    
        'annually_offer_price',  
        'quarterly_offer_price',
        'quarterly_plan_price',
        'sms',
        'email',
        'whatsapp',
         'status',
    ];
 
}
 