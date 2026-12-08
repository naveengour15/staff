<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\StaffAuthController;
use App\Http\Controllers\Api\Staff\StaffController;
use App\Http\Controllers\Api\Staff\PolicyController;
use App\Http\Controllers\Api\Staff\VisitController;
use App\Http\Controllers\Api\Staff\BroadcastController;
use App\Http\Controllers\Api\Staff\OnBoardingControllerApi;
use App\Http\Controllers\Api\Staff\TaskControllerApi;
use App\Http\Controllers\Api\Staff\LeaveControllerApi;

use App\Http\Controllers\Fsr\FsrCustomerController;
use App\Http\Controllers\Fsr\FsrPlanReminderController;

// 🔹 Public Routes
Route::post('/login', [StaffAuthController::class, 'sendOtp']);
Route::post('/verify-otp', [StaffAuthController::class, 'verifyOtp']);
Route::post('/resend-otp', [StaffAuthController::class, 'sendOtp']);

// 🔹 Protected: Logout uses JWT from header (NOT mobile)
Route::post('/logout', [StaffAuthController::class, 'logout']);

// ✅ NEW: Get Profile Endpoint
Route::get('/profile', [StaffController::class, 'getProfile']);

// Route::post('/leave_information', [StaffController::class, 'getLeaveInformation']);

// 🔹 Leave Information
Route::post('/leave_information', [StaffController::class, 'getLeaveInformation']);

// 🔹 Salary Information (NEW)
Route::post('/salary_information', [StaffController::class, 'getSalaryInformation']);

// 🔹 Attendance Status (NEW)
Route::post('/attendance_stauts', [StaffController::class, 'getAttendanceStatus']);

Route::get('/today_attendance', [StaffController::class, 'getTodayAttendanceWithBreaks']);
Route::post('/start_break', [StaffController::class, 'startBreak']);
Route::post('/end_break', [StaffController::class, 'endBreak']);

Route::get('/get_my_leaves', [StaffController::class, 'getMyLeaves']);

// 🔹 Monthly Attendance - Filter by month/year
Route::post('/monthly_attendance', [StaffController::class, 'getMonthlyAttendance']);

// 🔹 Policy APIs (GET - Token Auth, Slug Based)
Route::get('/terms-conditions', [PolicyController::class, 'getTermsConditions']);
Route::get('/official-rule-book', [PolicyController::class, 'getOfficialRuleBook']);
Route::get('/posh-policy', [PolicyController::class, 'getPoshPolicy']);
Route::get('/travel-allowance-policy', [PolicyController::class, 'getTravelAllowancePolicy']);


Route::post('/my_visits', [VisitController::class, 'getMyVisits']);           // Get visits list
Route::post('/add_visit', [VisitController::class, 'addTodayVisit']);  

// 🔹 Broadcast APIs (Token Auth)
Route::get('/broadcasts', [BroadcastController::class, 'getUnreadBroadcasts']);              // List unread
Route::post('/broadcasts/{broadcast}/read', [BroadcastController::class, 'markBroadcastRead']); // Mark accept/reject

Route::post('/clock-in-api', [OnBoardingControllerApi::class, 'clockIn']);
Route::post('/clock-out-api', [OnBoardingControllerApi::class, 'clockOut']);  


// ✅ NEW: Direct GET APIs
Route::get('/get_departments', [OnBoardingControllerApi::class, 'getDepartments']);
Route::get('/get_positions', [OnBoardingControllerApi::class, 'getRoles']);
Route::get('/get_employees_department', [OnBoardingControllerApi::class, 'getEmployeesByDepartment']);

// ✅ NEW: Register Employee (7 Fields Only)
Route::post('/register', [OnBoardingControllerApi::class, 'register']);
Route::post('/update-address', [OnBoardingControllerApi::class, 'updateAddress']);

Route::post('/update-education', [OnBoardingControllerApi::class, 'updateEducation']);
Route::post('/update-bank-details', [OnBoardingControllerApi::class, 'updateBankDetails']);

Route::post('/update-employment-history', [OnBoardingControllerApi::class, 'updateEmploymentHistory']);

Route::post('/update-nominee-emergency', [OnBoardingControllerApi::class, 'updateNomineeEmergency']);

Route::post('/update-compliance', [OnBoardingControllerApi::class, 'updateCompliance']);

// ✅ NEW: Document Upload APIs (Separate Required & Additional)
Route::post('/upload-required-documents', [OnBoardingControllerApi::class, 'uploadRequiredDocuments']);

Route::post('/upload-additional-documents', [OnBoardingControllerApi::class, 'uploadAdditionalDocuments']);
Route::get('/profile/status/{mobile}', [OnBoardingControllerApi::class, 'getProfileStatusByMobile']);


 // ✅ Create Task - POST
Route::post('/create-tasks-api', [TaskControllerApi::class, 'createTask']);

// ✅ Get Tasks - GET  
Route::get('/tasks-get-api', [TaskControllerApi::class, 'getTasks']);

// ✅ Update Status - PATCH
Route::post('/tasks-update-status-api/{id}', [TaskControllerApi::class, 'updateStatus']);

Route::get('/manager-employee-list-api', [TaskControllerApi::class, 'getManagerEmployeeList']);


 // 🔹 Apply for Leave (POST)
Route::post('/apply-leave-api', [LeaveControllerApi::class, 'applyLeave']);

// 🔹 Get My Leaves (GET) - Employee sees own leaves
Route::get('/get-my-leaves-api', [LeaveControllerApi::class, 'getMyLeaves']);

// 🔹 Get Employee Leaves (GET) - Manager sees subordinates' leaves
Route::get('/get-employee-leaves-api', [LeaveControllerApi::class, 'getEmployeeLeaves']);

// 🔹 Cancel Leave (PATCH) - Cancel own pending leave
Route::post('/cancel-leave-api/{id}', [LeaveControllerApi::class, 'cancelLeave']);
 

Route::post('/fsr/customer-store', [FsrCustomerController::class, 'store']);

Route::post('/fsr/customer-send-otp', [FsrCustomerController::class, 'sendOtp']);
Route::post('/fsr/customer-verify-otp', [FsrCustomerController::class, 'verifyOtp']);
Route::post('/fsr/customer-resend-otp', [FsrCustomerController::class, 'sendOtp']);

Route::post('/fsr/customer-store-guarantor', [FsrCustomerController::class, 'storeGuarantor']);

/// Send whatsapp message to customer
// Route::post('/fsr/plan-reminder', [FsrPlanReminderController::class, 'PlanReminder']);
// Plan Reminder Routes
Route::prefix('fsr')->name('fsr.')->group(function () {
    
    // Form submit + template send (POST)
    Route::post('/plan-reminder', [FsrPlanReminderController::class, 'PlanReminder']);
});