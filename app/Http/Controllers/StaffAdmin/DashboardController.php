<?php

namespace App\Http\Controllers\StaffAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the staff admin dashboard.
     */
    public function index()
    {
        // Add your dashboard logic here
        return view('staffadmin.dashboard');
    }
}
