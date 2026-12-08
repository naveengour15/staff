<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use SoftDeletes;

    protected $table = 'tickets';

    protected $fillable = [
        'tenant_id',
        'register_mobile_no',
        'reassign',
        'status',
        'ticket_no',
        'created_by_id',
        'updated_by_id',
        'type',
    ];

    public function trails()
    {
        return $this->hasMany(TicketTrail::class, 'ticket_id');
    }

    public function latestTrail()
    {
        return $this->hasOne(TicketTrail::class, 'ticket_id')->latestOfMany();
    }

    public function client()
    {
        return $this->belongsTo(FsrClients::class, 'register_mobile_no', 'mobile');
    }

    public function createdBy()
    {
        return $this->belongsTo(AdminUser::class, 'created_by_id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(AdminUser::class, 'updated_by_id');
    }
}
