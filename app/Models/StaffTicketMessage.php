<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffTicketMessage extends Model
{
    protected $table = 'staff_ticket_messages';

    protected $fillable = [
        'ticket_id',
        'sender_id',
        'sender_type',
        'receiver_id',
        'receiver_type',
        'message',
        'file'
    ];

    public function ticket()
    {
        return $this->belongsTo(StaffTicket::class, 'ticket_id');
    }
}
