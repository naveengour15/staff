<?php
namespace App\Repositories\Employee;
use Illuminate\Http\Request;

interface EmpDisputesRepositoryInterface
{
    public function myDisputes();

    public function submitDispute(Request $request);
}