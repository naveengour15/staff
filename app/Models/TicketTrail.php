<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketTrail extends Model
{
    use SoftDeletes;

    protected $table = 'ticket_trails';

    protected $fillable = [
        'tenant_id',
        'ticket_id',
        'register_mobile_no',
        'calling_mobile_no',
        'call_category',
        'call_type',
        'status',
        'master_category_id',
        'category_id',
        'sub_category_id',
        'description',
        'remark',
        'reassign',
        'updated_by_id',
        'create_by',
    ];

    public function user()
    {
        return $this->belongsTo(AdminUser::class, 'updated_by_id');
    }

    public function callCategoryRelation()
    {
        return $this->belongsTo(CallCategory::class, 'call_category');
    }

    public function masterCategory()
    {
        return $this->belongsTo(MasterTicketCategory::class, 'master_category_id');
    }

    public function category()
    {
        return $this->belongsTo(TicketCategory::class, 'category_id');
    }

    public function subCategory()
    {
        return $this->belongsTo(TicketSubcategory::class, 'sub_category_id');
    }

    public function ticketDescription()
    {
        return $this->belongsTo(TicketDescription::class, 'description');
    }

    public function assignedEmployee()
    {
        return $this->belongsTo(Employee::class, 'reassign');
    }

    public function client()
    {
        return $this->belongsTo(FsrClients::class, 'register_mobile_no', 'mobile');
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function createdByName()
    {
        return $this->belongsTo(AdminUser::class, 'create_by');
    }
}
