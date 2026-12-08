<?php
namespace App\Repositories\Employee;
use Illuminate\Http\Request;
use App\Models\Employee;

interface EmployeeDashboardRepositoryInterface
{
   public function getDashboardData(Request $request): array;
}