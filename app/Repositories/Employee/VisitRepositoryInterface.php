<?php

namespace App\Repositories\Employee;

interface VisitRepositoryInterface
{
    public function getVisitsByEmployee(int $employeeId, ?string $fromDate = null, ?string $toDate = null): array;
    
    public function addTodayVisit(int $employeeId, array $data): array;
}