<?php

namespace App\Repositories\Employee;

interface BroadcastRepositoryInterface
{
    public function getUnreadBroadcasts(int $employeeId, ?int $departmentId = null): array;
    
    public function markBroadcastRead(int $employeeId, int $broadcastId, string $status): array;
}