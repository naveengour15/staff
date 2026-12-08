<?php

namespace App\Models\fsr;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AdminUser;

class FsrActionTrail extends Model
{
    use HasFactory;

    protected $table = 'fsr_action_trails';

    protected $fillable = [
        'table_name',

        'reference_id',

        'action',

        'updated_by',

        'updated_by_role_id',

        'old_details',

        'details',

        'status',
    ];

    protected $casts = [
      'old_details' => 'array',
        'details' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(AdminUser::class, 'updated_by');
    }
}