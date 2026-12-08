<?php

namespace App\Http\Controllers\ServiceCenter;
use App\Http\Controllers\Controller;
use App\Models\servicecenter\ProductPartApproval;


class PartApprovalController extends Controller
{
    public function index()
    {
        $data = ProductPartApproval::with([
                'ticket',
                'serviceCenter',
                'engineer'
            ])
            ->latest()
            ->paginate(20);

        return view('servicecenter.admin.approvals', compact('data'));
    }
}