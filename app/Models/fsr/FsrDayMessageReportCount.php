<?php

namespace App\Models\fsr;

use Illuminate\Database\Eloquent\Model;

class FsrDayMessageReportCount extends Model
{
    protected $table = 'fsr_day_message_report_count';
    protected $fillable = [
        'date',
        'total_message',
        'before_message',
        'today_message',
        'after_message',
        'sent_message',
        'failed_message',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];
}