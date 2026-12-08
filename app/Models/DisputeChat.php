<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DisputeChat extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'dispute_id',
        'user_id',
        'user_type',
        'message',
        'attachments',
        'edited_at',
    ];

    protected $casts = [
        'attachments' => 'array',
        'edited_at'   => 'datetime',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    /**
     * Get the dispute that owns this chat.
     */
    public function dispute()
    {
        return $this->belongsTo(Dispute::class);
    }

    /**
     * Get the user who created this chat.
     */
    public function user()
    {      
        return $this->belongsTo(AdminUser::class, 'user_id');
    }

    /**
     * Check if message was edited.
     */
    public function isEdited(): bool
    {
        return $this->edited_at !== null;
    }

    /**
     * Get formatted attachments with full paths.
     */
    public function getFormattedAttachmentsAttribute()
    {
        if (! $this->attachments) {
            return [];
        }

        return array_map(function ($attachment) {
            return [
                'name' => $attachment['name'] ?? 'File',
                'path' => asset('storage/' . $attachment['path']),
                'size' => $attachment['size'] ?? 0,
                'type' => $attachment['type'] ?? 'unknown',
            ];
        }, $this->attachments);
    }
}
