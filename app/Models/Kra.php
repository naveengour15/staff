<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kra extends Model
{
    use HasFactory;

    protected $table = 'kras';

    protected $fillable = [
           'tenant_id','employee_id', 'month', 'year', 'target_description',
        'target_value', 'achieved_value', 'score_percent',
        'manager_note', 'entered_by',
    ];

    protected $casts = [
        'month'         => 'integer',
        'year'          => 'integer',
        'score_percent' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function adminUser()
    {
        return $this->belongsTo(AdminUser::class);
    }
}
