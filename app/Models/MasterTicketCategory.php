<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterTicketCategory extends Model
{
     use HasFactory, SoftDeletes;

    protected $table = 'master_ticket_categories';

    protected $fillable = [
        'tenant_id',
        'name',
        'description',
        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function ticketCategories()
    {
        return $this->hasMany(TicketCategory::class, 'master_category_id');
    }

    public function ticketSubcategories()
    {
        return $this->hasMany(TicketSubcategory::class, 'master_category_id');
    }
    
    public function categories()
    {
        return $this->hasMany(
            TicketCategory::class,
            'master_category_id'
        );
    }
}
