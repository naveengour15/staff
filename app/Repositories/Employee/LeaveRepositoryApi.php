<?php

namespace App\Repositories\Employee;

use App\Models\Leave;
use App\Models\Employee;
use App\Models\AdminUser;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class LeaveRepositoryApi implements LeaveRepositoryInterfaceApi
{
    // 🔹 Helper: Find Employee by User
    
    private function findEmployeeByUser(AdminUser $user): ?Employee
    {
        return Employee::where('tenant_id', $user->tenant_id)
            ->where(function ($query) use ($user) {
                $query->where('phone', $user->mobile)
                    ->orWhere('email', $user->email);
            })
            ->first();
    }


    // 🔹 Helper: Format Date to YYYY-MM-DD
    protected function formatDate($date): ?string
    {
        if (!$date) return null;
        if ($date instanceof \DateTimeInterface) {
            return $date->format('Y-m-d');
        }
        return Carbon::parse($date)->format('Y-m-d');
    }

    // 🔹 Helper: Format DateTime to YYYY-MM-DD HH:MM:SS
    protected function formatDateTime($date): ?string
    {
        if (!$date) return null;
        if ($date instanceof \DateTimeInterface) {
            return $date->format('Y-m-d H:i:s');
        }
        return Carbon::parse($date)->format('Y-m-d H:i:s');
    }

    // ─────────────────────────────────────────
    // 🔹 Apply Leave
    // ─────────────────────────────────────────
    public function applyLeave(int $userId, array $leaveData): array
    {
        DB::beginTransaction();
        try {
            $user = AdminUser::find($userId);
            if (!$user) return ['success' => false, 'message' => 'User not found'];

            $employee = $this->findEmployeeByUser($user);
            if (!$employee) return ['success' => false, 'message' => 'Employee record not found'];
            $tenantId = $employee->tenant_id;

            $fromDate = Carbon::parse($leaveData['from_date']);
            $toDate = Carbon::parse($leaveData['to_date']);
            $days = $fromDate->diffInDays($toDate) + 1;

            $leave = Leave::create([
                'employee_id'      => $employee->id,
                'tenant_id'      => $employee->tenant_id,
                'type'             => $leaveData['leave_type'],
                'from_date'        => $this->formatDate($leaveData['from_date']),
                'to_date'          => $this->formatDate($leaveData['to_date']),
                'days'             => $days,
                'reason'           => $leaveData['reason'] ?? null,
                'status'           => 'pending',
                'approved_by'      => null,
                'approved_at'      => null,
                'rejection_reason' => null,
                'applied_at'       => now(),
            ]);

            DB::commit();

            return [
                'success' => true,
                'message' => 'Leave applied successfully',
                'leave' => [
                    'id' => (int) $leave->id,
                    'type' => $leave->type,
                    'from_date' => $this->formatDate($leave->from_date),
                    'to_date' => $this->formatDate($leave->to_date),
                    'days' => $leave->days,
                    'reason' => $leave->reason,
                    'status' => $leave->status,
                    'applied_at' => $this->formatDateTime($leave->applied_at),
                    'is_single_day' => $leave->from_date === $leave->to_date,
                ]
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('LeaveRepositoryApi::applyLeave Error', [
                'user_id' => $userId, 'error' => $e->getMessage()
            ]);
            return ['success' => false, 'message' => 'Failed to apply leave: ' . $e->getMessage()];
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Get My Leaves (Employee's Own Leaves)
    // ─────────────────────────────────────────
    public function getMyLeaves(int $userId): array
    {
        try {
            $user = AdminUser::find($userId);
            if (!$user) return ['success' => false, 'message' => 'User not found', 'leaves' => []];

            $employee = $this->findEmployeeByUser($user);
            if (!$employee) return ['success' => false, 'message' => 'Employee record not found', 'leaves' => []];
            
            $tenantId = $employee->tenant_id;

            $leaves = Leave::where('employee_id', $employee->id)
                ->where('tenant_id', $tenantId)
                ->with('approver:id,name,email')
                ->latest()
                ->get();

            $transformedLeaves = $leaves->map(fn($leave) => $this->transformLeave($leave, $employee))->values()->all();

            return [
                'success' => true,
                'message' => 'Leaves fetched successfully',
                'leaves' => $transformedLeaves,
                'total_count' => count($transformedLeaves),
                'employee' => [
                    'id' => $employee->id,
                    'full_name' => $employee->full_name,
                    'employee_code' => $employee->employee_code ?? 'N/A'
                ]
            ];

        } catch (\Exception $e) {
            Log::error('LeaveRepositoryApi::getMyLeaves Error', ['user_id' => $userId, 'error' => $e->getMessage()]);
            return ['success' => false, 'message' => 'Failed to fetch leaves', 'leaves' => []];
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Get Employee Leaves (Manager sees subordinates' leaves)
    // ─────────────────────────────────────────
    public function getEmployeeLeaves(int $managerUserId): array
    {
        try {
            $managerUser = AdminUser::find($managerUserId);
            if (!$managerUser) return ['success' => false, 'message' => 'User not found', 'employee_leaves' => []];

            $managerEmployee = $this->findEmployeeByUser($managerUser);
            if (!$managerEmployee) return ['success' => false, 'message' => 'Employee record not found', 'employee_leaves' => []];
            $tenantId = $managerEmployee->tenant_id;
            // 🔹 Find all employees who report to this manager
            $subordinateIds = Employee::where('reporting_manager_id', $managerEmployee->id)
                ->where('tenant_id', $tenantId)
                ->whereNotIn('status', ['exited', 'inactive'])
                ->pluck('id');

            if ($subordinateIds->isEmpty()) {
                // ✅ No subordinates - return empty array with manager info
                return [
                    'success' => true,
                    'message' => 'No subordinates found',
                    'manager' => [
                        'id' => $managerEmployee->id,
                        'full_name' => $managerEmployee->full_name,
                        'employee_code' => $managerEmployee->employee_code ?? 'N/A',
                        'is_manager' => false
                    ],
                    'employee_leaves' => [],
                    'total_count' => 0,
                    'note' => 'You are not a manager of any employee. Only your own leaves will appear in "My Leaves".'
                ];
            }

            // 🔹 Fetch leaves of all subordinates
            $leaves = Leave::where('tenant_id', $tenantId)->whereIn('employee_id', $subordinateIds)
                ->with(['employee:id,full_name,employee_code', 'approver:id,name,email'])
                ->latest()
                ->get();

            $transformedLeaves = $leaves->map(function($leave) {
                return [
                    'id' => (int) $leave->id,
                    'employee' => [
                        'id' => $leave->employee?->id,
                        'full_name' => $leave->employee?->full_name,
                        'employee_code' => $leave->employee?->employee_code ?? 'N/A'
                    ],
                    'type' => $leave->type,
                    'from_date' => $this->formatDate($leave->from_date),
                    'to_date' => $this->formatDate($leave->to_date),
                    'days' => (int) $leave->days,
                    'reason' => $leave->reason,
                    'status' => $leave->status,
                    'notes' => $leave->notes,
                    'approved_by' => $leave->approved_by,
                    'approved_at' => $this->formatDateTime($leave->approved_at),
                    'rejection_reason' => $leave->rejection_reason,
                    'applied_at' => $this->formatDateTime($leave->created_at),
                    'is_approved' => $leave->status === 'approved',
                    'is_pending' => $leave->status === 'pending',
                    'is_rejected' => $leave->status === 'rejected',
                    'is_single_day' => $leave->from_date === $leave->to_date,
                    'can_cancel' => false  // Manager cannot cancel subordinate's leave via this API
                ];
            })->values()->all();

            return [
                'success' => true,
                'message' => 'Subordinate leaves fetched successfully',
                'manager' => [
                    'id' => $managerEmployee->id,
                    'full_name' => $managerEmployee->full_name,
                    'employee_code' => $managerEmployee->employee_code ?? 'N/A',
                    'is_manager' => true,
                    'subordinate_count' => $subordinateIds->count()
                ],
                'employee_leaves' => $transformedLeaves,
                'total_count' => count($transformedLeaves)
            ];

        } catch (\Exception $e) {
            Log::error('LeaveRepositoryApi::getEmployeeLeaves Error', [
                'manager_user_id' => $managerUserId, 'error' => $e->getMessage()
            ]);
            return ['success' => false, 'message' => 'Failed to fetch employee leaves', 'employee_leaves' => []];
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Cancel Leave (Only own pending leaves)
    // ─────────────────────────────────────────
    public function cancelLeave(int $userId, int $leaveId): array
    {
        try {
            $user = AdminUser::find($userId);
            if (!$user) return ['success' => false, 'message' => 'User not found'];

            $employee = $this->findEmployeeByUser($user);
            if (!$employee) return ['success' => false, 'message' => 'Employee record not found'];
           
            $tenantId = $employee->tenant_id;
            $leave = Leave::where('id', $leaveId)
                ->where('tenant_id', $tenantId)
                ->where('employee_id', $employee->id)
                ->first();

            if (!$leave) {
                return ['success' => false, 'message' => 'Leave not found or access denied'];
            }

            // ✅ Only "pending" leaves can be cancelled
            if ($leave->status !== 'pending') {
                return [
                    'success' => false,
                    'message' => 'Only pending leaves can be cancelled. Current status: ' . $leave->status,
                    'current_status' => $leave->status,
                    'allowed_action' => $leave->status === 'approved' ? 'Contact admin to revoke approval' : 'Leave already processed'
                ];
            }

            // ✅ Update status to cancelled
            $leave->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancelled_by' => $employee->id
            ]);

            return [
                'success' => true,
                'message' => 'Leave cancelled successfully',
                'leave' => [
                    'id' => (int) $leave->id,
                    'type' => $leave->type,
                    'from_date' => $this->formatDate($leave->from_date),
                    'to_date' => $this->formatDate($leave->to_date),
                    'days' => $leave->days,
                    'reason' => $leave->reason,
                    'status' => $leave->status,
                    'previous_status' => 'pending',
                    'cancelled_at' => $this->formatDateTime($leave->cancelled_at),
                    'cancelled_by_employee_id' => $leave->cancelled_by
                ]
            ];

        } catch (\Exception $e) {
            Log::error('LeaveRepositoryApi::cancelLeave Error', [
                'user_id' => $userId, 'leave_id' => $leaveId, 'error' => $e->getMessage()
            ]);
            return ['success' => false, 'message' => 'Failed to cancel leave: ' . $e->getMessage()];
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Helper: Transform Leave Model to API Response
    // ─────────────────────────────────────────
    protected function transformLeave($leave, $employee): array
    {
        return [
            'id' => (int) $leave->id,
            'type' => $leave->type,
            'from_date' => $this->formatDate($leave->from_date),
            'to_date' => $this->formatDate($leave->to_date),
            'days' => (int) $leave->days,
            'reason' => $leave->reason,
            'status' => $leave->status,
            'notes' => $leave->notes,
            'approved_by' => $leave->approved_by,
            'approved_at' => $this->formatDateTime($leave->approved_at),
            'rejection_reason' => $leave->rejection_reason,
            'applied_at' => $this->formatDateTime($leave->created_at),
            'cancelled_at' => $leave->cancelled_at ? $this->formatDateTime($leave->cancelled_at) : null,
            
            // 🔹 Approver Details
            'approver' => $leave->approver ? [
                'id' => (int) $leave->approver->id,
                'name' => $leave->approver->name,
                'email' => $leave->approver->email,
            ] : null,
            
            // 🔹 Helper Flags for Frontend
            'is_approved' => $leave->status === 'approved',
            'is_pending' => $leave->status === 'pending',
            'is_rejected' => $leave->status === 'rejected',
            'is_cancelled' => $leave->status === 'cancelled',
            'is_single_day' => $leave->from_date === $leave->to_date,
            
            // 🔹 Action Permissions
            'can_cancel' => $leave->status === 'pending',  // Only pending can be cancelled by owner
            'can_edit' => false,  // Edit not allowed via API
        ];
    }
}