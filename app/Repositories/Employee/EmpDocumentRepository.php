<?php

namespace App\Repositories\Employee;

use Illuminate\Http\Request;

class EmpDocumentRepository implements EmpDocumentRepositoryInterface
{
    public function getDashboardData(Request $request): array
    {
        return [];
    }
}