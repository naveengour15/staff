<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketCategory extends Model
{
     use HasFactory, SoftDeletes;

    protected $table = 'ticket_categories';

    protected $fillable = [
        'tenant_id',
        'master_category_id',
        'name',
        'description',
        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function masterCategory()
    {
        return $this->belongsTo(MasterTicketCategory::class, 'master_category_id');
    }

    public function subcategories()
    {
        return $this->hasMany(TicketSubcategory::class, 'ticket_category_id');
    }
    

    public function getByMasterCategory($masterId)
    {
        $categories = TicketCategory::where('master_category_id', $masterId)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json([
            'status' => true,
            'data' => $categories
        ]);
    }
}
