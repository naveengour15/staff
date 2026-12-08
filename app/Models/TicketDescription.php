<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketDescription extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ticket_descriptions';

    protected $fillable = [
        'tenant_id',
        'master_category_id',
        'ticket_category_id',
        'ticket_subcategory_id',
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

    public function category()
    {
        return $this->belongsTo(TicketCategory::class, 'ticket_category_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(TicketSubcategory::class, 'ticket_subcategory_id');
    }
}
