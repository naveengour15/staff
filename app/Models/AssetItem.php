<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetItem extends Model
{
    protected $table = 'asset_items';

    protected $fillable = [
        'tenant_id',
         'name',
         'qty',
         'status',
    ];

    protected $casts = [
        'accessory' => 'array',
    ];

    

    public function assignments()
    {
        return $this->hasMany(AssetAssignItem::class, 'asset_item_id');
    }

 
    
}
