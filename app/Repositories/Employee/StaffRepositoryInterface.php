<?php
namespace App\Repositories\Employee;

interface StaffRepositoryInterface
{
    public function getProfile(int $userId): ?array;

    public function getLeaveInformationOnly(int $userId, int $month, int $year): ?array;
    public function getSalaryInformationOnly(int $userId, int $month, int $year): ?array;
    public function getAttendanceStatsOnly(int $userId, int $month, int $year): ?array;

    public function getTodayAttendanceWithBreaks(int $userId): ?array;
    public function getMyLeaves(int $userId): ?array;

    public function startBreak(int $userId): ?array;
    public function endBreak(int $userId): ?array;

    // 🔹 Add this method to interface
    public function getMonthlyAttendance(int $userId, int $month, int $year): ?array;
    
}