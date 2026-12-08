<?php

namespace App\Repositories\Employee;

use App\Models\Leave;
use Illuminate\Http\Request;

interface EmpAttendanceRepositoryInterface
{
    
   public function clockIn(Request $request, int $employeeId, int $shiftTimeId, ?string $selfiePath = null);
   public function clockOut(Request $request);

   public function startBreak(Request $request);
   public function endBreak(Request $request);

   public function attendanceHistory(Request $request);

   public function myLeaves();

   public function applyLeave(Request $request);
   public function cancelLeave(Leave $leave);
}