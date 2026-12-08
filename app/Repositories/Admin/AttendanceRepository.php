<?php
 
namespace App\Repositories\Admin;
use App\Models\Attendance;
use Illuminate\Support\Facades\Log;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;

use App\Repositories\Admin\ActionTrailRepositoryInterface;

class AttendanceRepository  implements AttendanceRepositoryInterface
{
    protected $actionTrailRepository;

    public function __construct(ActionTrailRepositoryInterface $actionTrailRepository)
    {
        $this->actionTrailRepository = $actionTrailRepository;
    }

    public function updateLeaveOnAttendance($leave)
    {   
        try {
            if (!$leave) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'No leave records found',
                    'updated_count' => 0
                ]);
            }
            $tenantId = getTenantId();
            $totalUpdated = 0;
            $totalInserted = 0;
        
            if (in_array($leave->type, ['halfday_paid', 'halfday_unpaid'])) {

                    $leaveStatus = 'half_day';

            } elseif(in_array($leave->type, ['compensate'])) {
                $leaveStatus = 'compensate';
            } else {

                $leaveStatus = 'leave';
            }

            // ✅ Loop through each date in leave range
            $period = CarbonPeriod::create($leave->from_date, $leave->to_date);
            foreach ($period as $date) {

                $currentDate = $date->format('Y-m-d'); // ✅ THIS IS YOUR CURRENT DATE

                // ✅ Check if attendance exists
                $attendance = Attendance::where('employee_id', $leave->employee_id)->where('tenant_id', $tenantId)
                    ->whereDate('date', $currentDate)
                    ->first();
                  
                if ($attendance) {

                    // ✅ Update only if absent
                        $attendance->update(['status' => $leaveStatus, 
                        'marked_by' => auth()->id()]);
                        $totalUpdated++;
                
                } else {
                    // ✅ Insert new attendance
                    $attendance = Attendance::create([
                        'tenant_id' => $tenantId,
                        'employee_id' => $leave->employee_id,
                        'shift_time_id' => $leave->employee->shift_time_id,
                        'date' => $currentDate,
                        'status' => $leaveStatus,
                        'marked_by' => auth()->id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $attendance = $attendance->fresh();

                    $this->actionTrailRepository->storeActionTrail([
                        'table_name' => 'attendances',
                        'reference_id' => $attendance->id,
                        'action' => 'add',
                        'old_details' => null,
                        'details' => $attendance->toArray(),
                        'status' => 'success',
                    ]);

                    
                    $totalInserted++;
                }
            }
            

            return response()->json([
                'status' => 'success',
                'message' => 'Attendance processed from leave',
                'updated_count' => $totalUpdated,
                'inserted_count' => $totalInserted
            ]);

        } catch (\Exception $e) {

            Log::error('Auto leave marking failed', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong',
            ], 500);
        }
    }
}