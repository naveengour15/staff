<?php

namespace App\Models\servicecenter;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductSerialNumber extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'category_id',
        'sub_category_id',
        'product_id',
        'dealer_id',
        'serial_no',
        'qr_code',
        'barcode',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function subCategory()
    {
        return $this->belongsTo(ProductSubCategory::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

}