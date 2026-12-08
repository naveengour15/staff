<?php

namespace App\Repositories\Admin;

use App\Models\Employee;

interface PjpRepositoryInterface
{
    /**
     * Employee PJP Pagination
     */
    public function paginateForEmployee($employeeId, $perPage = 20);

    /**
     * Employee Month List
     */
    public function getEmployeeMonths($employeeId);

    /**
     * Find Single Month
     */
    public function findMonthWithDetails($id);

    /**
     * Store PJP
     */
    public function storePjp(array $validated, Employee $employee, $userId);

    /**
     * Update PJP
     */
    public function updatePjp($id, array $validated, $userId);

    /**
     * Store single PJP row
     */
    public function storeSinglePjp(array $validated, Employee $employee, $userId);
}