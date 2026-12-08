<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketSubcategory extends Model
{
  use HasFactory, SoftDeletes;

    protected $table = 'ticket_subcategories';

    protected $fillable = [
        'tenant_id',
        'master_category_id',
        'ticket_category_id',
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

    public function ticketCategory()
    {
        return $this->belongsTo(TicketCategory::class, 'ticket_category_id');
    }
}
