<?php

namespace App\Repositories\Employee;

use App\Models\HrBroadcast;
use App\Models\HrBroadcastRead;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Support\Facades\Log;

class BroadcastRepository implements BroadcastRepositoryInterface
{
    /**
     * Get unread broadcasts for employee
     */
    public function getUnreadBroadcasts(int $employeeId, ?int $departmentId = null): array
    {
        try {
            // $tenantId = getTenantIdApi();
            $employee = Employee::find($employeeId);
            if (!$employee) {
                return ['success' => false, 'error' => 'Employee not found', 'code' => 'EMPLOYEE_NOT_FOUND'];
            }
            $tenantId =  $employee->tenant_id;

            $query = HrBroadcast::query()
                ->where('tenant_id', $tenantId)
                ->where(function ($q) use ($employee, $departmentId) {
                    // 🔹 Recipient: All employees
                    $q->where('recipient_type', 'all')
                    
                    // 🔹 Recipient: Individual employee
                    ->orWhere(function ($sub) use ($employee) {
                        $sub->where('recipient_type', 'individual')
                            ->where('employee_id', $employee->id);
                    });

                    // 🔹 Recipient: Department (if employee has department)
                    if ($departmentId) {
                        $q->orWhere(function ($sub) use ($departmentId) {
                            $sub->where('recipient_type', 'department')
                                ->where('department_id', $departmentId);
                        });
                    }
                })
                // 🔹 Exclude already read broadcasts
                ->whereDoesntHave('reads', function ($q) use ($employee) {
                    $q->where('employee_id', $employee->id);
                });

            $broadcasts = $query->latest()->limit(20)->get([
                'id', 'subject', 'message', 'recipient_type', 
                'department_id', 'employee_id', 'sender_name', 'status', 'created_at'
            ]);

            $transformed = $broadcasts->map(fn($item) => [
                'id' => (int) $item->id,
                'subject' => $item->subject,
                'message' => $item->message,
                'recipient_type' => $item->recipient_type,
                'sender_name' => $item->sender_name,
                'status' => $item->status,
                'created_at' => $item->created_at?->format('Y-m-d H:i:s'),
                'created_at_formatted' => $item->created_at?->format('d M Y h:i A'),
            ])->values()->all();

            return [
                'success' => true,
                'broadcasts' => $transformed,
                'total_count' => count($transformed),
                'employee_id' => $employeeId,
                'department_id' => $departmentId,
            ];

        } catch (\Exception $e) {
            Log::error('BroadcastRepository::getUnreadBroadcasts Error', [
                'employee_id' => $employeeId,
                'error' => $e->getMessage()
            ]);
            return ['success' => false, 'error' => 'Failed to fetch broadcasts', 'code' => 'SERVER_ERROR'];
        }
    }

    /**
     * Mark broadcast as read (accept/reject)
     */
    public function markBroadcastRead(int $employeeId, int $broadcastId, string $status): array
    {
        try {

            // $tenantId = getTenantIdApi();
            // 🔹 Validate status
            if (!in_array($status, ['accept', 'reject'])) {
                return ['success' => false, 'error' => 'Invalid status. Use accept or reject.', 'code' => 'INVALID_STATUS'];
            }
            $Employee = Employee::find($employeeId);
            $tenantId = $Employee->tenant_id;

            // 🔹 Get broadcast
            $broadcast = HrBroadcast::find($broadcastId);
            if (!$broadcast) {
                return ['success' => false, 'error' => 'Broadcast not found', 'code' => 'BROADCAST_NOT_FOUND'];
            }

            // 🔹 Check if broadcast is visible to employee (same logic as web)
            if (!$this->isVisibleToEmployee($broadcast, $employeeId)) {
                return ['success' => false, 'error' => 'Unauthorized broadcast access', 'code' => 'UNAUTHORIZED'];
            }

            
           

            // 🔹 Create/Update read record
            HrBroadcastRead::updateOrCreate(
                [
                    'tenant_id'       => $tenantId,
                    'hr_broadcast_id' => $broadcastId,
                    'employee_id' => $employeeId,
                ],
                [
                    'read_at' => now(),
                    'status' => $status,
                ]
            );

            return [
                'success' => true,
                'message' => "Broadcast {$status}ed successfully.",
                'broadcast_id' => $broadcastId,
                'status' => $status,
            ];

        } catch (\Exception $e) {
            Log::error('BroadcastRepository::markBroadcastRead Error', [
                'employee_id' => $employeeId,
                'broadcast_id' => $broadcastId,
                'error' => $e->getMessage()
            ]);
            return ['success' => false, 'error' => 'Failed to update broadcast status', 'code' => 'SERVER_ERROR'];
        }
    }

    /**
     🔹 Private Helper: Check if broadcast is visible to employee
     */
    private function isVisibleToEmployee(HrBroadcast $broadcast, int $employeeId): bool
    {
        // $tenantId = getTenantIdApi();
        $employee = Employee::find($employeeId);
        if (!$employee) return false;
        $tenantId = $employee->tenant_id;

        // 🔹 All employees can see
        if ($broadcast->recipient_type === 'all') return true;

        // 🔹 Individual recipient
        if ($broadcast->recipient_type === 'individual' && $broadcast->employee_id === $employeeId) {
            return true;
        }

        // 🔹 Department recipient
        if ($broadcast->recipient_type === 'department') {
            $deptId = Department::where('name', $employee->department)->where('tenant_id', $tenantId)->value('id');
            if ($deptId && $broadcast->department_id === $deptId) return true;
        }

        return false;
    }
}