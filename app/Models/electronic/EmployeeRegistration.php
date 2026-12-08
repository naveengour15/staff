<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeRegistration extends Model
{
    use HasFactory;

    protected $connection = 'mysql_electronic';
    protected $table = 'employees_registration';

    protected $fillable = [
        'full_name',
        'date_of_birth',
        'gender',
        'contact_number',
        'alternate_mobile_number',
        'email',
        'employee_id',
        'department',
        'designation',
        'date_of_joining',
        'employee_type',
        'blood_group',
        'bank_name',
        'account_number',
        'ifsc_swift_code',
        'pan_tax_id',
        'id_proof_type',
        'id_proof_file',
        'address_proof_file',
        'role_id',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'date_of_joining' => 'date',
    ];

    public function departmentObj()
    {
        return $this->belongsTo(EcomDepartment::class, 'department', 'id');
    }
    public function role()
    {
        return $this->belongsTo(EcomRole::class, 'role_id', 'id');
    }
}
