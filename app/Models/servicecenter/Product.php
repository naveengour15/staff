<?php

namespace App\Models\servicecenter;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [        
        'tenant_id',
        'serial_no',
        'product_name',
        'photo',
        'model_name',
        'category_id',
        'sub_category_id',
        'components',
        'status',
    ];

    protected $casts = [
        'components' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function subCategory()
    {
        return $this->belongsTo(ProductSubCategory::class);
    }
}
