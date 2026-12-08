<?php

namespace App\Models\servicecenter;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\AdminUser;

class ServiceTicketsEngFeedbackLog extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'service_ticket_id',
        'by',
        'name',
        'by_id',
        'date',
        'feedback',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Ticket Relation
     */
    public function ticket()
    {
        return $this->belongsTo(ServiceTicket::class, 'service_ticket_id');
    }

    /**
     * Engineer Relation
     */
    public function engineer()
    {
        return $this->belongsTo(ServiceCenterStaff::class, 'by_id');
    }

    /**
     * Service Center Relation
     */
    public function serviceCenter()
    {
        return $this->belongsTo(ServiceCenter::class, 'by_id');
    }

    /**
     * Admin Relation
     */
    public function admin()
    {
        return $this->belongsTo(AdminUser::class, 'by_id');
    }

    /**
     * Get actual creator based on `by`
     */
    public function getByUserAttribute()
    {
        return match ($this->by) {
            'eng' => $this->engineer,
            'sc'  => $this->serviceCenter,
            'admin' => $this->admin,
            default => null,
        };
    }
}