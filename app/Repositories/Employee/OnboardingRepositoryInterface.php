<?php

namespace App\Repositories\Employee;

interface OnboardingRepositoryInterface
{
    public function clockIn(int $employeeId, array $data): array;
    public function clockOut(int $employeeId, array $data): array;

    // 🔹 NEW: Register Employee
    public function registerEmployee(array $data): array; // ✅ NEW

     // 🔹 NEW: Update Address by Phone
    public function updateAddressByPhone(string $phone, array $addressData): array;
    public function updateEducationByPhone(string $phone, array $educationData): array;

    public function updateBankDetailsByPhone(string $phone, array $bankData): array;

      // 🔹 NEW: Update Employment History by Phone
    public function updateEmploymentHistoryByPhone(string $phone, array $employmentData): array;
    
    public function updateNomineeEmergencyByPhone(string $phone, array $nomineeData): array;

    public function updateComplianceByPhone(string $phone, array $complianceData): array;

    // 🔹 NEW: Document Upload APIs (Separate Required & Additional)
    public function uploadRequiredDocuments(string $phone, array $documents): array;
    public function uploadAdditionalDocuments(string $phone, array $documents): array;

}