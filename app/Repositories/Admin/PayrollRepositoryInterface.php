<?php

namespace App\Repositories\Admin;

use Illuminate\Http\Request;

interface PayrollRepositoryInterface
{
    public function getPayrolls($search, $departmentId, $month, $year, $paymentStatus = null);
    public function getFnfPayrolls($search, $departmentId, $month, $year, $paymentStatus = null);
    public function getDepartments();
    public function getClaims();

    public function runPayroll($month, $year);

    public function updateStatus($payroll, $status);

    public function approveTa($id, $data);
    public function rejectTa($id, $data);
    public function recordPayment($payrollId, $data);
    public function recordClaimPayment($claimId, $data);
}