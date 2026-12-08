<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lead extends Model
{
   use HasFactory;

    protected $table = 'leads';

    protected $fillable = [
        'scraper_id',
        'business_name',
        'contact_name',
        'email',
        'phone',
        'website',
        'address',
        'city',
        'category',
        'source',
        'status',
        'notes',
        'leadtype',
        'quiz_time',
        'quiz_url',
    ];

    protected $casts = [
        'scraper_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
