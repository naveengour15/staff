<?php

namespace App\Repositories\Admin;

use Illuminate\Http\Request;
use App\Models\Employee;

interface EmployeeRepositoryInterface
{
    public function getAllEmployees();

    public function createEmployee(Request $request);

    public function updateEmployee(Request $request, Employee $employee);

    public function deleteEmployee(Employee $employee);

    public function saveAppraisal(Request $request);

    public function destroyAppraisal($id);

    public function updateOfferDeadline(Request $request, $id);
}