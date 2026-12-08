<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaffAdmin\DashboardController as StaffDashboardController;
use App\Http\Controllers\StaffAdmin\LeaveController as StaffLeaveController;
use App\Http\Controllers\StaffAdmin\TravelClaimController;


/*
|--------------------------------------------------------------------------
| Staff Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register staff admin routes for your application.
| These routes are loaded by the RouteServiceProvider with the 'staffadmin' middleware group.
|
*/

Route::prefix('staffadmin')->name('staffadmin.')->middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/', [StaffDashboardController::class, 'index'])->name('dashboard');

    // Leave Management for Employees
    Route::get('leaves', [StaffLeaveController::class, 'index'])->name('leaves.index');
    Route::post('leaves/apply', [StaffLeaveController::class, 'apply'])->name('leaves.apply');
    Route::post('leaves/{leave}/cancel', [StaffLeaveController::class, 'cancel'])->name('leaves.cancel');

    //travel Claim
    Route::get('travel-claim', [TravelClaimController::class, 'index'])->name('travel-claim.index');
    Route::post('travel-claim/store', [TravelClaimController::class, 'store'])->name('travel-claim.store');
   
});
