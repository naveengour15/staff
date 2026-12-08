<?php

namespace App\Repositories\Employee;

use Illuminate\Http\Request;

interface TaskRepositoryInterfaceApi
{
    public function createTask(array $taskData, int $assignedByUserId): array;
    public function getTasks(Request $request, int $employeeId): array;
    public function updateAssignmentStatus(int $taskId, int $employeeId, string $status): array;
}