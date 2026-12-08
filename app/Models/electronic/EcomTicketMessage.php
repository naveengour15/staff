<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;

class EcomTicketMessage extends Model
{
    protected $connection = 'mysql_electronic';
    protected $table = 'ecom_ticket_messages';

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
        return $this->belongsTo(EcomTicket::class, 'ticket_id');
    }
}
