<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetAssignItem extends Model
{
    protected $fillable = [
        'tenant_id',
        'employee_id',
        'asset_item_id',
        'description',
          'qty',
        'status',
        'previous_status',
        'assign_date',
        'accept_date',
        'submit_date',
    ];

    protected $casts = [
        'assign_date' => 'date',
        'accept_date' => 'date',
        'submit_date' => 'date',
    ];

    // =========================
    // RELATIONS
    // =========================

   

   
     public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    // public function assetItem()
    // {
    //     return $this->belongsTo(AssetItem::class, 'asset_item_id');
    // }

    public function asset()
{
    return $this->belongsTo(AssetItem::class, 'asset_item_id');
}
}
