<?php

namespace App\Repositories\Employee;

interface LeaveRepositoryInterfaceApi
{
    public function applyLeave(int $userId, array $leaveData): array;
    public function getMyLeaves(int $userId): array;
    public function getEmployeeLeaves(int $managerUserId): array;
    public function cancelLeave(int $userId, int $leaveId): array;
}