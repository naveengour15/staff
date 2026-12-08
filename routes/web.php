<?php

use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;
use App\Http\Controllers\Staff\EmployeeDashboardController;
use App\Http\Controllers\EmployeeDocumentController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\OnboardingTrackerController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\PerformanceController;
use App\Http\Controllers\Admin\ComplianceController;
use App\Http\Controllers\Admin\DisputeController;
use App\Http\Controllers\Admin\OffboardingController;
use App\Http\Controllers\Admin\CommunicationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\DocumentTrackerController;
use App\Http\Controllers\Admin\HolidayController;
use App\Http\Controllers\Onboarding\OnboardingController;
use App\Http\Controllers\Onboarding\OtpController;
use App\Http\Controllers\Onboarding\StaffOnboardingController;
use App\Http\Controllers\StaffAdmin\ClientController;
use App\Http\Controllers\Admin\LopRegisterController;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\EmployeeTaskAssignmentController;
use App\Http\Controllers\Admin\EmployeeTaskPerformenaceController;
use App\Http\Controllers\Admin\ClientController as AdminClientController;
use App\Http\Controllers\Admin\AvPrimeClientController;
use App\Http\Controllers\Admin\TicketTrailController;
use App\Http\Controllers\Admin\WhatsAppTemplateSettingController;
use App\Http\Controllers\Admin\TicketController;
use App\Http\Controllers\Admin\DisputeChatController;
use App\Http\Controllers\Admin\AllWebInquiryController;
use App\Http\Controllers\Admin\ActionTrailController;
use App\Http\Controllers\Admin\BillingController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\VisitController;

use App\Http\Controllers\SuperAdmin\SADashboardController;
use App\Http\Controllers\SuperAdmin\SAWebInquryController;
use App\Http\Controllers\SuperAdmin\TenantController;
use App\Http\Controllers\SuperAdmin\SAWhatsAppTemplateAddSettingController;
use App\Http\Controllers\SuperAdmin\SALeadsController;
use App\Http\Controllers\SuperAdmin\SAPlanController;
use App\Http\Controllers\SuperAdmin\SAReportController;
use App\Http\Controllers\SuperAdmin\SAMarketingTemplateController;
use App\Http\Controllers\SuperAdmin\SATicketsController;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Payment\RazorpayController;

    Route::get('/send-process-pending-campaigns', function () {
            Artisan::call('campaigns:process-pending');

            return response()->json([
                'success' => true,
                'message' => Artisan::output(),
            ]);
        });

    // ── PUBLIC: Employee Onboarding ───────────────────────────
    Route::prefix('onboarding')->name('onboarding.')->group(function () {
        Route::get('/{token}',          [OnboardingController::class, 'show'])->name('show');
        Route::post('/submit',          [OnboardingController::class, 'submit'])->name('submit');
        Route::get('/success/{ref}',    [OnboardingController::class, 'success'])->name('success');
        Route::post('/resume',          [OnboardingController::class, 'resume'])->name('resume');
        Route::post('/upload-document', [OnboardingController::class, 'uploadDocument'])->name('upload-document');
    });

    // ── Onboarding Staff Registration───────────────────────────────────────────

    // OTP
    Route::prefix('otp')->name('otp.')->group(function () {
        Route::post('/send',   [OtpController::class, 'send'])->name('send');
        Route::post('/verify', [OtpController::class, 'verify'])->name('verify');
    });

    Route::get('/staff-onboarding/get-roles/{departmentId}', [StaffOnboardingController::class, 'getRolesByDepartment'])->name('staff-onboarding.get-roles');
    Route::post('/staff-onboarding/get-staff', [StaffOnboardingController::class, 'getStaff'])->name('staff-onboarding.get-staff');

    Route::post('/staff-onboarding/get-status', [StaffOnboardingController::class, 'getStatus'])->name('staff-onboarding.status');
    Route::post('/staff-onboarding/save-personal', [StaffOnboardingController::class, 'savePersonalInfo'])->name('staff-onboarding.save-personal');
    Route::post('/staff-onboarding/save-step2', [StaffOnboardingController::class, 'saveEmploymentDetails2'])->name('staff-onboarding.save.step2');
    Route::post('/staff-onboarding/save-step3', [StaffOnboardingController::class, 'saveEmploymentDetails3'])->name('staff-onboarding.save.step3');
    Route::post('/staff-onboarding/save-step4', [StaffOnboardingController::class, 'saveEmploymentDetails4'])->name('staff-onboarding.save.step4');
    Route::post('/staff-onboarding/save-step5', [StaffOnboardingController::class, 'saveEmploymentDetails5'])->name('staff-onboarding.save.step5');
    Route::post('/staff-onboarding/save-step6', [StaffOnboardingController::class, 'saveEmploymentDetails6'])->name('staff-onboarding.save.step6');
    Route::post('/staff-onboarding/save-step7', [StaffOnboardingController::class, 'saveEmploymentDetails7'])->name('staff-onboarding.save.step7');
    Route::post('/staff-onboarding/save-step8', [StaffOnboardingController::class, 'saveEmploymentDetails8'])->name('staff-onboarding.save.step8');
    Route::post('/staff-onboarding/save-step9', [StaffOnboardingController::class, 'saveEmploymentDetails9'])->name('staff-onboarding.save.step9');
    Route::post('/staff-onboarding/save-step10', [StaffOnboardingController::class, 'saveEmploymentDetails10'])->name('staff-onboarding.save.step10');
    Route::post('/staff-onboarding/save-step11', [StaffOnboardingController::class, 'saveEmploymentDetails11'])->name('staff-onboarding.save.step11');
    Route::post('/staff-onboarding/save-step12', [StaffOnboardingController::class, 'saveEmploymentDetails12'])->name('staff-onboarding.save.step12');
    Route::post('/staff-onboarding/save-step13', [StaffOnboardingController::class, 'saveEmploymentDetails13'])->name('staff-onboarding.save.step13');
    Route::post('/staff-onboarding/generate-pdf', [StaffOnboardingController::class, 'generatePdf'])
    ->name('staff-onboarding.generate-pdf');
    Route::post('/staff-onboarding/save-address', [StaffOnboardingController::class, 'saveAddressInfo'])->name('staff-onboarding.save-address');
    Route::post('/staff-onboarding/save-bank', [StaffOnboardingController::class, 'saveBankInfo'])->name('staff-onboarding.save-bank');
    Route::post('/staff-onboarding/upload-document', [StaffOnboardingController::class, 'uploadDocument'])->name('staff-onboarding.upload-document');
    Route::post('/staff-onboarding/save-emergency', [StaffOnboardingController::class, 'saveEmergencyContact'])->name('staff-onboarding.save-emergency');
    Route::post('/staff-onboarding/complete', [StaffOnboardingController::class, 'completeOnboarding'])->name('staff-onboarding.complete');
    Route::get('/staff-onboarding/get-data', [StaffOnboardingController::class, 'getData'])->name('staff-onboarding.get-data');
    Route::post('/staff-onboarding/otp/send', [StaffOnboardingController::class, 'sendOtp'])->name('staff-onboarding.otp.send');
    Route::post('/staff-onboarding/otp/verify', [StaffOnboardingController::class, 'verifyOtp'])->name('staff-onboarding.otp.verify');
    Route::post('/staff-onboarding/otp/resend', [StaffOnboardingController::class, 'resendOtp'])->name('staff-onboarding.otp.resend');
    Route::post('/staff-onboarding/delete-document', [StaffOnboardingController::class, 'deleteDocument'])->name('staff-onboarding.delete-document');
    Route::get('/staff-onboarding/download/{id}', [StaffOnboardingController::class, 'downloadDocument'])->name('staff-onboarding.download');
    Route::post('/staff-onboarding/check-employee-code', [StaffOnboardingController::class, 'checkEmployeeCode'])->name('staff-onboarding.check-employee-code');

    //Route::get('/staff-onboarding', [StaffOnboardingController::class, 'index'])->name('staff-onboarding');
    Route::get('/staff-onboarding/{tenantname}', [StaffOnboardingController::class, 'index'])->name('staff-onboarding.tenantname');
    // ── LOGIN ───────────────────────────────────────────
    Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

    // ── STAFF LOGIN (OTP-based) ─────────────────────────
    Route::get('/stafflogin', [App\Http\Controllers\Auth\LoginController::class, 'showStaffLoginForm'])->name('staff.login');
    Route::post('/stafflogin/send-otp', [App\Http\Controllers\Auth\LoginController::class, 'sendOtp'])->name('staff.send-otp');
    Route::post('/stafflogin/verify-otp', [App\Http\Controllers\Auth\LoginController::class, 'verifyOtp'])->name('staff.verify-otp');
    Route::get('/auto-login', [App\Http\Controllers\Auth\LoginController::class, 'autoLogin'])->name('staff.auto-login');
    Route::get('/accaccess', [App\Http\Controllers\Auth\LoginController::class, 'accaccess'])->name('accaccess');

    // ── Super ADMIN PANEL (Super Admin, HR, Manager + Granted Employees) ───────────────────────────────────────────
    Route::prefix('superadmin')->name('superadmin.')->middleware(['auth', 'panel:superadmin'])->group(function () { 
        Route::get('/', [SADashboardController::class, 'index'])->name('dashboard');
        Route::resource('web-inquries', SAWebInquryController::class);
        Route::get('/tenant', [TenantController::class, 'index'])->name('tenant.index');


        //Setting
        Route::get('/tenant/{type}/{id}', [TenantController::class, 'Setting'])->name('tenant.setting');
        Route::post('/tenant/mail', [TenantController::class, 'storeMail'])->name('tenant.mail');
        Route::post('/tenant/whatsapp', [TenantController::class, 'storeWhatsapp'])->name('tenant.whatsapp');
        Route::post('/tenant/sms', [TenantController::class, 'storeSms'])->name('tenant.sms');
        Route::post('/tenant/gateway_charges', [TenantController::class, 'storeGatewayCharges'])->name('tenant.gateway_charges');
        Route::put('/tenant/update-status/{id}', [TenantController::class, 'updateStatus'])->name('tenant.updateStatus');
        Route::put('/checkout-setting/{id}', [TenantController::class, 'updateCheckoutSetting'])->name('checkout.setting.update');
        Route::post('/tenant/whatsapp-template-status',[TenantController::class, 'updateWhatsappTemplateStatus'])->name('tenant.whatsapp.template.status');
        Route::post('/tenant/whatsapp-template-all',[TenantController::class, 'activateAllWhatsappTemplates'])->name('tenant.whatsapp.template.all');


       
        Route::get('/whatsapp-template-settings',[SAWhatsAppTemplateAddSettingController::class, 'index'])->name('whatsapp-template-settings.index');
        Route::get('/whatsapp-template-settings/export', [SAWhatsAppTemplateAddSettingController::class, 'exportTemplate'])->name('whatsapp-template-settings.export');
        Route::post('/whatsapp-template-settings/import', [SAWhatsAppTemplateAddSettingController::class, 'importTemplate'])->name('whatsapp-template-settings.import');
        Route::post('whatsapp-template-settings/{id}/status',[WhatsAppTemplateSettingController::class, 'updateStatus'])->name('whatsapp-template-settings.status');
         
        Route::get('/tenant/{type}/{id}/edit', [TenantController::class, 'edit'])->name('tenant.edit');
        Route::post('/tenant/{type}/{id}/update', [TenantController::class, 'update'])->name('tenant.update');
        
       Route::put('/payment-option/{type}/{id}', [TenantController::class, 'changeStatus'])->name('tenant.payment_option.update');
       Route::put('/store-status/{type}/{id}', [TenantController::class, 'changeStoreStatus'])->name('tenant.store_status.update');
       Route::delete('/tenant/{type}/{id}',[TenantController::class, 'destroy'])->name('tenant.destroy');
       Route::get('tenant/{type}/show/{id}',[TenantController::class, 'show'])->name('tenant.show');

        //    Route::put('/tenant/update_default_setting/{id}', [TenantController::class, 'updateDefaultSetting'])->name('tenant.update_default_setting');

        Route::put('/tenant/update_default_setting/{id}/{type}',[TenantController::class, 'updateDefaultSetting']
        )->name('tenant.update_default_setting');
        Route::put('/tenant/update-gateway-status/{id}', [TenantController::class, 'updateGatewayStatus'])->name('tenant.update_gateway_status');
        Route::post('/tenant/electronic/renew-plan',[SAPlanController::class, 'renewPlan'])->name('tenant.electronic.renew-plan');
        Route::post('/user-billing/get-plan-detail',[SAPlanController::class, 'getPlanDetail'])->name('user-billing.get_plan_detail');

        Route::get('/tenant/update-notification-wallet-all-tenant', [SAPlanController::class, 'updateNotificationWalletAllTenant'])
             ->name('update-notification-wallet-all-tenant');
      
       Route::post('/tenant/get-plans-by-type',[SAPlanController::class, 'getPlansByType'])->name('tenant.get-plans-by-type');
       Route::post('/tenant/electronic/renew-plan',[SAPlanController::class, 'renewPlan'])->name('tenant.electronic.renew-plan');
       Route::post('/user-billing/get-plan-detail',[SAPlanController::class, 'getPlanDetail'])->name('user-billing.get_plan_detail');
       
       //POS
       Route::post('/tenant/get-plans-by-type-pos',[SAPlanController::class, 'getPlansByTypePos'])->name('tenant.get-plans-by-type-pos');
       Route::post('/tenant/pos/renew-plan-pos', [SAPlanController::class, 'renewPlanPos'])->name('tenant.pos.renew-plan');
       
       Route::get('/superadmin/login-as-tenant/{tenantId}/{type?}',[TenantController::class, 'loginAsTenant'])->name('panel.login-as-tenant');
       Route::put('/pos-status/{type}/{id}', [TenantController::class, 'changePosStatus'])->name('tenant.pos_status.update'); 

    
      // AJAX Billing Endpoints
        Route::get('/tenant/billing-history/{type}/{tenant}',[TenantController::class, 'getBillingHistory'])->name('tenant.billing.history');
        Route::get('/tenant/download-billing/{type}/{billing}',[TenantController::class, 'downloadBillingTenant'])->name('tenant.download.billing');
    
        Route::put('/status/{type}/{id}',[TenantController::class,'changeTenantStatus'])->name('tenant.status.update');
        
        //── Plan ──────────────────────────────────────────────────────────
        Route::get('/plan',                [SAPlanController::class, 'index'])->name('plan.index');
        Route::get('/plan/{id}/edit',      [SAPlanController::class, 'edit'])->name('plan.edit');
        Route::put('plan/{id}/update',     [SAPlanController::class, 'update'])->name('plan.update');
        Route::get('plan/create',          [SAPlanController::class, 'create'])->name('plan.create');
        Route::post('plan/store',          [SAPlanController::class, 'store'])->name('plan.store');
        Route::get('/plan/business-setup/business-types/{categoryId}', [SAPlanController::class, 'getBusinessTypesByCategory'])->name('plan.business-types.by-category');
        Route::put('/plan/status/{type}/{id}', [SAPlanController::class, 'changeStatus'])->name('plan.status.update');

        
        Route::get('plan/create-pos',          [SAPlanController::class, 'createPos'])->name('plan.create-pos');
        Route::post('plan/store-pos',          [SAPlanController::class, 'storePos'])->name('plan.store-pos');
        Route::get('/plan/{id}/edit-pos',      [SAPlanController::class, 'editPos'])->name('plan.edit-pos');
        Route::put('plan/{id}/update-pos',     [SAPlanController::class, 'updatePos'])->name('plan.update-pos');
        Route::put('/plan/status-pos/{type}/{id}', [SAPlanController::class, 'changeStatusPos'])->name('plan.status-pos.update');

        
          //── repots route ──────────────────────────────────────────────────────────
        Route::get('/report',                [SAReportController::class, 'index'])->name('report.index');
        Route::get('/report/store',          [SAReportController::class, 'storeIndex'])->name('report.store');
        Route::get('/report/revenue',        [SAReportController::class, 'revenueIndex'])->name('report.revenue');
        Route::get('/report/transaction',    [SAReportController::class, 'transactionIndex'])->name('report.transaction');
        Route::get('/report/activation',     [SAReportController::class, 'activationIndex'])->name('report.activation');
        Route::get('/report/usages',        [SAReportController::class, 'usagesIndex'])->name('report.usages');


        
        // // ── Leads ──────────────────────────────────────────────────────────
        Route::get('/leads',                    [SALeadsController::class, 'index'])->name('leads.index');
        Route::post('/leads',                   [SALeadsController::class, 'store'])->name('leads.store');
        Route::post('/leads/{id}/status',       [SALeadsController::class, 'updateStatus'])->name('leads.updateStatus');
        Route::put('/leads/{id}',               [SALeadsController::class, 'update'])->name('leads.update');
        Route::delete('/leads/{id}',            [SALeadsController::class, 'destroy'])->name('leads.destroy');
        Route::get('/leads/export',             [SALeadsController::class, 'export'])->name('leads.export');
        Route::get('/leads/sample',             [SALeadsController::class, 'sampleCsv'])->name('leads.sample');
        Route::post('/leads/import',            [SALeadsController::class, 'import'])->name('leads.import');
        Route::get('/leads/import-progress',    [SALeadsController::class, 'importProgress'])->name('leads.import.progress');
        Route::get('/leads-settings',           [SALeadsController::class, 'settings'])->name('leads.settings');
        Route::post('/leads-settings',          [SALeadsController::class, 'storeSettings'])->name('leads.settings.store');
        Route::get('/leads-templates',          [SALeadsController::class, 'templates'])->name('leads.templates');
        Route::post('/leads-templates',         [SALeadsController::class, 'storeTemplate'])->name('leads.templates.store');
        Route::delete('/leads-templates/{id}',  [SALeadsController::class, 'destroyTemplate'])->name('leads.templates.destroy');
        Route::get('/leads-send',               [SALeadsController::class, 'sendCampaign'])->name('leads.send');
        Route::post('/leads-send/process',      [SALeadsController::class, 'processCampaign'])->name('leads.send.process');
        Route::get('/leads/api',                [SALeadsController::class, 'getLeadsApi'])->name('leads.api');
        Route::get('/leads-campaigns',          [SALeadsController::class, 'campaigns'])->name('leads.campaigns');
        Route::get('/leads-campaigns/{id}',     [SALeadsController::class, 'campaignDetail'])->name('leads.campaign.detail');
        Route::get('/leads-scraper',            [SALeadsController::class, 'scraper'])->name('leads.scraper');
        Route::post('/leads-scraper/process',   [SALeadsController::class, 'processScrape'])->name('leads.scraper.process');
        

        //Tickets
        Route::get('/ticket', [SATicketsController::class, 'index'])->name('tickets.index');
        Route::get('/ticket/show/{id}', [SATicketsController::class, 'show'])->name('tickets.show');
        Route::get('/ticket/create', [SATicketsController::class, 'create'])->name('tickets.create');
        Route::post('/ticket/store', [SATicketsController::class, 'store'])->name('tickets.store');
        Route::get('/ticket/edit/{id}', [SATicketsController::class, 'edit'])->name('tickets.edit');
        Route::put('/ticket/update/{id}', [SATicketsController::class, 'update'])->name('tickets.update');
        Route::delete('/ticket/delete/{id}', [SATicketsController::class, 'destroy'])->name('tickets.destroy');
        Route::post('/ticket/send-message/{id}', [SATicketsController::class, 'sendMessage'])->name('tickets.send-message');
        Route::get('/ticket/messages/{id}', [SATicketsController::class, 'getMessages'])->name('tickets.get-messages');

        //Add On
          // // ── Marketing Template ──────────────────────────────────────────────────────────
         Route::resource('marketing-template', SAMarketingTemplateController::class);
         Route::post('/marketing-template/approve',[SAMarketingTemplateController::class,'approveTemplate'])->name('marketing-template.approve');
         Route::get('/marketing-template/{id}/approve-data',[SAMarketingTemplateController::class,'getApproveData'])->name('marketing-template.approve-data');
    });
   
    // ── ADMIN PANEL (Super Admin, HR, Manager + Granted Employees) ───────────────────────────────────────────
    Route::prefix('admin')->name('admin.')->middleware(['auth', 'panel:admin'])->group(function () {

        // Admin Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::post('/employees/{id}/confirm-probation', [DashboardController::class, 'confirmProbation'])
        ->name('employees.confirm-probation');

        Route::post('employees/{employee}/set-probation', [EmployeeController::class, 'setProbation'])
            ->name('employees.set-probation');

        // Employees
        Route::resource('employees', EmployeeController::class);
        Route::post('employees/{employee}/send-onboarding-link', [EmployeeController::class, 'sendOnboardingLink'])->name('employees.send-link');
        Route::post('employees/{employee}/documents/upload', [EmployeeController::class, 'uploadDocument'])->name('employees.documents.upload');
        Route::delete('employees/{employee}/documents/{document}', [EmployeeController::class, 'deleteDocument'])->name('employees.documents.delete');
        Route::get('employees/{employee}/documents',             [EmployeeController::class, 'documents'])->name('employees.documents');
        Route::get('employees/documents/{document}/download',    [EmployeeController::class, 'downloadDocument'])->name('employees.documents.download');
        Route::patch('employees/documents/{document}/status',    [EmployeeController::class, 'updateDocumentStatus'])->name('employees.documents.update-status');
        Route::post('employees/toggle-login/{employee}', [EmployeeController::class, 'toggleLogin'])->name('employees.toggle-login');
        Route::get('employee/sample', [EmployeeController::class, 'downloadEmployeeSample'])->name('employees.sample');
        Route::post('employee/import', [EmployeeController::class, 'importEmployeeExcel'])->name('employees.import');
        Route::get('/employees/offer-letter/{id}', [EmployeeController::class, 'offerLetter'])->name('employees.offer.letter');
        Route::post('/employee/offer-deadline/{id}',[EmployeeController::class, 'updateOfferDeadline'])->name('employees.saveDeadline');
        Route::get('/employee/salary-history/{employee}', [EmployeeController::class, 'salaryHistory'])->name('employees.salary.history');
        Route::get('/employee/payment-history',[EmployeeController::class,'paymentHistory'])->name('employees.payment.history');

        // Agar aapke routes 'admin' prefix ya middleware me hain, to us hisaab se adjust karein
        Route::post('/employees/update-shift-time', [EmployeeController::class, 'updateShiftTime'])->name('employees.updateShiftTime');
        Route::get('/bank-details', [EmployeeController::class, 'bankDetails'])->name('employees.bank-details');
       
        // ✅ Appraisal Modal Route
        // routes/web.php
        Route::post('/appraisal/save', [EmployeeController::class, 'saveAppraisal'])->name('appraisal.save');


        Route::delete('/appraisal/delete/{id}',
            [EmployeeController::class,'destroyAppraisal'])
            ->name('appraisal.delete');
        
        // Departments
        Route::resource('departments', DepartmentController::class)->except(['show']);
        Route::post('departments/sync-counts', [DepartmentController::class, 'syncCounts'])->name('departments.sync-counts');
        
        // Clients
        Route::get('clients', [AdminClientController::class, 'index'])->name('clients.index');
        Route::get('clients/export', [AdminClientController::class, 'export'])->name('clients.export');
        Route::post('clients/import', [AdminClientController::class, 'import'])->name('clients.import');
        Route::post('clients/store', [AdminClientController::class, 'store'])->name('clients.store');
        Route::get('clients/{id}/edit', [AdminClientController::class, 'edit'])->name('clients.edit');
        Route::post('clients/{id}/update', [AdminClientController::class, 'update'])->name('clients.update');
        Route::delete('clients/{id}', [AdminClientController::class, 'destroy'])->name('clients.destroy');
        Route::get('get-countries', [AdminClientController::class, 'getCountries'])->name('get-countries');
        Route::get('get-states/{countryId}', [AdminClientController::class, 'getStates'])->name('get-states');
        Route::get('get-cities/{stateId}', [AdminClientController::class, 'getCities'])->name('get-cities');

        // AV Prime Clients (uses 'clients' table)
        Route::get('clients/av-prime', [AvPrimeClientController::class, 'index'])->name('clients.av-prime');
        Route::get('clients/av-prime/export', [AvPrimeClientController::class, 'export'])->name('clients.av-prime.export');
        Route::post('clients/av-prime/import', [AvPrimeClientController::class, 'import'])->name('clients.av-prime.import');
        Route::post('clients/av-prime/store', [AvPrimeClientController::class, 'store'])->name('clients.av-prime.store');
        Route::get('clients/av-prime/{id}/edit', [AvPrimeClientController::class, 'edit'])->name('clients.av-prime.edit');
        Route::post('clients/av-prime/{id}/update', [AvPrimeClientController::class, 'update'])->name('clients.av-prime.update');
        Route::delete('clients/av-prime/{id}', [AvPrimeClientController::class, 'destroy'])->name('clients.av-prime.destroy');

        // ticket
        Route::get('/ticket', [TicketController::class, 'index'])->name('ticket.index');

        // Master
        Route::post('/master/store', [TicketController::class, 'masterStore'])->name('master.store');
        Route::put('/master/update/{id}', [TicketController::class, 'masterUpdate'])
        ->name('master.update');

        Route::delete('/master/delete/{id}', [TicketController::class, 'masterDelete'])->name('master.delete');

        // Category
        Route::post('/category/store', [TicketController::class, 'categoryStore'])->name('category.store');
        Route::get('/category/edit/{id}', [TicketController::class, 'categoryEdit'])->name('category.edit');
        Route::put('/category/update/{id}', [TicketController::class, 'categoryUpdate'])->name('category.update');
        Route::delete('/category/delete/{id}', [TicketController::class, 'categoryDelete'])->name('category.delete');

        // Sub Category
        Route::post('/sub/store', [TicketController::class, 'subStore'])->name('sub.store');
        Route::put('/sub/update/{id}', [TicketController::class, 'subUpdate'])->name('sub.update');
        Route::delete('/sub/delete/{id}', [TicketController::class, 'subDelete'])->name('sub.delete');
        
        // Ticket Description
        Route::post('/desc/store', [TicketController::class, 'descStore'])->name('desc.store');
        Route::put('/desc/update/{id}', [TicketController::class, 'descUpdate'])->name('desc.update');
        Route::delete('/desc/delete/{id}', [TicketController::class, 'descDelete'])->name('desc.delete');

        // Call Category
        Route::post('/call/store', [TicketController::class, 'callStore'])->name('call.store');
        Route::put('/call/update/{id}', [TicketController::class, 'callUpdate'])->name('call.update');
        Route::delete('/call/delete/{id}', [TicketController::class, 'callDelete'])->name('call.delete');


        // Ticket Trails
        Route::get('ticket-trails', [TicketTrailController::class, 'index'])->name('ticket-trails.index');
        Route::post('ticket-trails', [TicketTrailController::class, 'store'])->name('ticket-trails.store');
        Route::get('ticket-trails/{id}/edit', [TicketTrailController::class, 'edit'])->name('ticket-trails.edit');
        Route::put('ticket-trails/{id}/update', [TicketTrailController::class, 'update'])->name('ticket-trails.update');
        Route::delete('ticket-trails/{id}', [TicketTrailController::class, 'destroy'])->name('ticket-trails.destroy');
        Route::get('search-client-by-mobile', [TicketTrailController::class, 'searchClientByMobile'])->name('ticket-trails.search-client');
        Route::get('get-ticket-categories/{masterId}', [TicketTrailController::class, 'getCategories'])->name('ticket-trails.get-categories');
        Route::get('get-ticket-subcategories/{categoryId}', [TicketTrailController::class, 'getSubcategories'])->name('ticket-trails.get-subcategories');
        Route::get('get-ticket-descriptions', [TicketTrailController::class, 'getTicketDescriptions'])->name('ticket-trails.get-descriptions');
        Route::get('ticket-trails-export', [TicketTrailController::class, 'export'])->name('ticket-trails.export');
        Route::get('ticket-trails-history/{id}', [TicketTrailController::class, 'getHistory'])->name('ticket-trails.history');

        // Onboarding Tracker
        Route::get('onboarding',                             [OnboardingTrackerController::class, 'index'])->name('onboarding.index');
        Route::post('onboarding/{employee}/send-reminder',   [OnboardingTrackerController::class, 'sendReminder'])->name('onboarding.remind');
        Route::post('onboarding/{employee}/mark-complete',   [OnboardingTrackerController::class, 'markComplete'])->name('onboarding.complete');

        // Attendance & Leave
        Route::get('attendance',                      [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('attendance/mark',                [AttendanceController::class, 'mark'])->name('attendance.mark');
        Route::put('attendance/{attendance}/update-status', [AttendanceController::class, 'updateStatus'])->name('attendance.update-status');
        Route::get('attendance/leaves',               [AttendanceController::class, 'leaves'])->name('attendance.leaves');
        Route::post('attendance/leaves/{leave}/approve', [AttendanceController::class, 'approveLeave'])->name('attendance.leaves.approve');
        Route::post('attendance/leaves/{leave}/reject',  [AttendanceController::class, 'rejectLeave'])->name('attendance.leaves.reject');
        Route::post('attendance/leaves/apply',        [AttendanceController::class, 'applyLeave'])->name('attendance.leaves.apply');
        Route::post('attendance/leaves/{leave}/update-type', [AttendanceController::class, 'updateType'])->name('attendance.leaves.update-type');
        Route::post('shifttime',                [AttendanceController::class, 'shifttime'])->name('shifttime');
        Route::delete('shifttime/{shift}', [AttendanceController::class, 'deleteShift'])->name('shift.delete');
        Route::post('attendance/add-status',[AttendanceController::class, 'addStatus'])->name('attendance.add-status');
        Route::get('/attendance/late-report', [AttendanceController::class, 'lateReport'])->name('attendance.late-report');
        Route::get('attendance/leave-tracker', [AttendanceController::class, 'leaveTracker'])->name('attendance.leave-tracker');
        Route::get('attendance/employee-balance/{employee}', [AttendanceController::class, 'getEmployeeBalance'])->name('attendance.employee-balance');
        Route::get('attendance/export', [AttendanceController::class, 'export'])->name('attendance.export');

        // leave performance
        Route::get('leave-performance', [App\Http\Controllers\Admin\LeavePerfomanceController::class, 'index'])->name('leavePerformance.index');
        Route::get('leave-performance/balances', [App\Http\Controllers\Admin\LeavePerfomanceController::class, 'balances'])->name('leavePerformance.balances');
        Route::get('leave-performance/reports', [App\Http\Controllers\Admin\LeavePerfomanceController::class, 'reports'])->name('leavePerformance.reports');
        Route::get('leave-performance/lop-data', [App\Http\Controllers\Admin\LeavePerfomanceController::class, 'lopData'])->name('leavePerformance.lopData');
        Route::get('leave-performance/history', [App\Http\Controllers\Admin\LeavePerfomanceController::class, 'history'])->name('leavePerformance.history');
        Route::post('leave-performance/store', [App\Http\Controllers\Admin\LeavePerfomanceController::class, 'store'])->name('leavePerformance.store');
        Route::get('leave-performance/pending', [App\Http\Controllers\Admin\LeavePerfomanceController::class, 'pendingLeaves'])->name('leavePerformance.pending');

        Route::get('leave-performance/updateLeavesBalance', [App\Http\Controllers\Admin\LeavePerfomanceController::class, 'updateLeavesBalance'])->name('leavePerformance.updateLeavesBalance');
        
        // Visits
        Route::get('visits', [App\Http\Controllers\Admin\VisitController::class, 'index'])->name('visits.index');
        Route::get('visits/month-visits', [App\Http\Controllers\Admin\VisitController::class, 'monthVisits'])->name('visits.month-visits');
        Route::get('visits/mobile-history', [App\Http\Controllers\Admin\VisitController::class, 'mobileHistory'])->name('visits.mobile-history');
        Route::get('visits/{staff_id}/{date}', [App\Http\Controllers\Admin\VisitController::class, 'show'])->name('visits.show');
        Route::get('visits/export', [VisitController::class, 'export'])->name('visits.export');
        
        // Payroll & TA
        Route::get('payroll',                            [PayrollController::class, 'index'])->name('payroll.index');
        Route::post('payroll/run',                       [PayrollController::class, 'run'])->name('payroll.run');
        Route::get('payroll/{payroll}/slip',             [PayrollController::class, 'slip'])->name('payroll.slip');
        Route::get('payroll/ta-claim',                   [PayrollController::class, 'ta'])->name('payroll.taview');
        Route::get('payroll/ta-claims',                  [PayrollController::class, 'taClaims'])->name('payroll.ta');
        Route::post('payroll/claim/{claim}/approve', [PayrollController::class, 'approveClaim'])->name('payroll.claim.approve');
        Route::post('payroll/claim/{claim}/reject',  [PayrollController::class, 'rejectClaim'])->name('payroll.claim.reject');
        Route::put('payroll/claim/{claim}', [PayrollController::class, 'updateClaimStatus'])->name('payroll.update.claim');
        Route::post('payroll/claim/{claim}/payment', [PayrollController::class, 'recordClaimPayment'])->name('payroll.claim.payment');
        Route::get('payroll/claim/{claim}/payments', [PayrollController::class, 'claimPayments'])->name('payroll.claim.payments');
        Route::put('payroll/{payroll}', [PayrollController::class, 'update'])->name('payroll.update');
        Route::post('payroll/{payroll}/payment', [PayrollController::class, 'recordPayment'])->name('payroll.payment');
        Route::get('payroll/{payroll}/payments', [PayrollController::class, 'payments'])->name('payroll.payments');
        Route::post('payroll/{payroll}/arrear', [PayrollController::class, 'storeArrear'])->name('payroll.arrear.store');
        Route::put('payroll/arrear/{arrear}', [PayrollController::class, 'updateArrear'])->name('payroll.arrear.update');
        Route::delete('payroll/arrear/{arrear}', [PayrollController::class, 'destroyArrear'])->name('payroll.arrear.destroy');
        Route::post('payroll/approve', [PayrollController::class, 'approveTa'])->name('payroll.taview.approve');
        Route::post('payroll/reject', [PayrollController::class, 'rejectTa'])->name('payroll.taview.reject');

         Route::get('payroll/ta-claims/detail', [PayrollController::class, 'employeeMonthClaims'])->name('payroll.ta.detail');
        
         
        Route::get('payroll/lop-register', [LopRegisterController::class, 'index'])->name('payroll.lop');
        Route::post('payroll/lop-register', [LopRegisterController::class, 'store'])->name('payroll.lop.store');


        // Performance & KRA
        Route::get('performance',                [PerformanceController::class, 'index'])->name('performance.index');
        Route::post('performance/kra',           [PerformanceController::class, 'storeKra'])->name('performance.kra.store');
        Route::put('performance/kra/{kra}',      [PerformanceController::class, 'updateKra'])->name('performance.kra.update');
        Route::get('performance/probation',      [PerformanceController::class, 'probation'])->name('performance.probation');
        Route::post('performance/probation/{e}', [PerformanceController::class, 'reviewProbation'])->name('performance.probation.review');

        //  document Tracker
        Route::get('document',[DocumentTrackerController::class, 'index'])->name('document.index');
        Route::post('document/{employee}/update', [DocumentTrackerController::class, 'update'])->name('document.update');

        // RBAC - Role & Permission Management
        Route::prefix('roles')->name('roles.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\RoleController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\RoleController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\RoleController::class, 'store'])->name('store');
            Route::get('/{role}', [\App\Http\Controllers\Admin\RoleController::class, 'show'])->name('show');
            Route::get('/{role}/edit', [\App\Http\Controllers\Admin\RoleController::class, 'edit'])->name('edit');
            Route::put('/{role}', [\App\Http\Controllers\Admin\RoleController::class, 'update'])->name('update');
            Route::delete('/{role}', [\App\Http\Controllers\Admin\RoleController::class, 'destroy'])->name('destroy');
            Route::post('/{role}/toggle-status', [\App\Http\Controllers\Admin\RoleController::class, 'toggleStatus'])->name('toggle-status');
        });

        // Access Management
        Route::prefix('access')->name('access.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AccessManagementController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\AccessManagementController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\AccessManagementController::class, 'store'])->name('store');
            Route::get('/{user}', [\App\Http\Controllers\Admin\AccessManagementController::class, 'show'])->name('show');
            Route::post('/{user}/update', [\App\Http\Controllers\Admin\AccessManagementController::class, 'update'])->name('update');
            Route::post('/module', [\App\Http\Controllers\Admin\AccessManagementController::class, 'storeModule'])->name('module.store');
            Route::post('/bulk-update', [\App\Http\Controllers\Admin\AccessManagementController::class, 'bulkUpdate'])->name('bulk-update');
            Route::delete('/{user}', [\App\Http\Controllers\Admin\AccessManagementController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('permissions')->name('permissions.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\PermissionController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\PermissionController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\PermissionController::class, 'store'])->name('store');
            Route::get('/{permission}', [\App\Http\Controllers\Admin\PermissionController::class, 'show'])->name('show');
            Route::get('/{permission}/edit', [\App\Http\Controllers\Admin\PermissionController::class, 'edit'])->name('edit');
            Route::put('/{permission}', [\App\Http\Controllers\Admin\PermissionController::class, 'update'])->name('update');
            Route::delete('/{permission}', [\App\Http\Controllers\Admin\PermissionController::class, 'destroy'])->name('destroy');
            Route::post('/{permission}/toggle-status', [\App\Http\Controllers\Admin\PermissionController::class, 'toggleStatus'])->name('toggle-status');
        });

        // Compliance & Legal
        Route::get('compliance',                         [ComplianceController::class, 'index'])->name('compliance.index');
        Route::post('compliance/send-mass-reminder',     [ComplianceController::class, 'massReminder'])->name('compliance.mass-reminder');
        Route::post('compliance/bulk-update',            [ComplianceController::class, 'bulkUpdate'])->name('compliance.bulk-update');
        Route::post('compliance/{employee}/update',      [ComplianceController::class, 'update'])->name('compliance.update');
        Route::get('compliance/audit-trail',             [ComplianceController::class, 'auditTrail'])->name('compliance.audit');

        // Disputes
        Route::get('disputes',              [DisputeController::class, 'index'])->name('disputes.index');
        Route::post('disputes',             [DisputeController::class, 'store'])->name('disputes.store');
        Route::get('disputes/{dispute}',    [DisputeController::class, 'show'])->name('disputes.show');
        Route::put('disputes/{dispute}',    [DisputeController::class, 'update'])->name('disputes.update');

        // Dispute Chat
        Route::prefix('disputes/{dispute}/chats')->name('disputes.chats.')->group(function () {
            Route::get('/', [DisputeChatController::class, 'getChats'])->name('index');
            Route::post('/', [DisputeChatController::class, 'store'])->name('store');
            Route::put('{chat}', [DisputeChatController::class, 'update'])->name('update');
            Route::delete('{chat}', [DisputeChatController::class, 'destroy'])->name('destroy');
        });
    
        // Offboarding & FNF
        Route::get('offboarding',                         [OffboardingController::class, 'index'])->name('offboarding.index');
        Route::get('offboarding/fnf-check', [OffboardingController::class, 'fnfCheck'])->name('offboarding.fnf-check'); 
        Route::post('offboarding/initiate',               [OffboardingController::class, 'initiate'])->name('offboarding.initiate');
        Route::get('offboarding/{offboarding}',           [OffboardingController::class, 'show'])->name('offboarding.show');
        Route::post('offboarding/{offboarding}/approve-fnf', [OffboardingController::class, 'approveFnf'])->name('offboarding.fnf.approve');
        Route::post('offboarding/{offboarding}/update', [OffboardingController::class, 'updateoffboarding'])->name('offboarding.update');
    

        // Communications
        Route::get('communication',       [CommunicationController::class, 'index'])->name('communication.index');
        Route::post('communication/send', [CommunicationController::class, 'send'])->name('communication.send');
        Route::post('communication/send-whatsapp', [CommunicationController::class, 'sendWhatsApp'])->name('communication.send-whatsapp');

        
        // Reports
        Route::get('reports',                    [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/headcount',          [ReportController::class, 'headcount'])->name('reports.headcount');
        Route::get('reports/payroll',            [ReportController::class, 'payroll'])->name('reports.payroll');
        Route::get('reports/compliance',         [ReportController::class, 'compliance'])->name('reports.compliance');
        Route::get('reports/attrition',          [ReportController::class, 'attrition'])->name('reports.attrition');
        Route::get('reports/export/{type}',      [ReportController::class, 'export'])->name('reports.export');
        
        // Tasks
        Route::get('tasks', [EmployeeTaskAssignmentController::class, 'index'])->name('tasks.index');
        Route::post('tasks', [EmployeeTaskAssignmentController::class, 'store'])->name('tasks.store');
        Route::put('tasks/{id}', [EmployeeTaskAssignmentController::class, 'update'])->name('tasks.update');
        Route::delete('tasks/{id}', [EmployeeTaskAssignmentController::class, 'destroy'])->name('tasks.destroy');
        Route::post('tasks/assignment/{id}', [EmployeeTaskAssignmentController::class, 'updateAssignment'])->name('tasks.assignment.update');
        Route::post('tasks/assignment/{id}/reassign', [EmployeeTaskAssignmentController::class, 'reassign'])->name('tasks.assignment.reassign');
        Route::post('tasks/{id}/approve', [EmployeeTaskAssignmentController::class, 'approveTask'])->name('tasks.approve');



        // Tasks new dashbaord 
        Route::get('tasks-performance', [EmployeeTaskPerformenaceController::class, 'index'])->name('tasksPerformance.index');
        Route::post('tasks-performance/store', [EmployeeTaskPerformenaceController::class, 'store'])->name('tasksPerformance.store');
        Route::get('tasks-list', [EmployeeTaskPerformenaceController::class, 'tasklist'])->name('tasksPerformance.tasklist');
        Route::get('tasks-overdue', [EmployeeTaskPerformenaceController::class, 'overdue'])->name('tasksPerformance.overdue');
        Route::get('tasks-emp-report', [EmployeeTaskPerformenaceController::class, 'empReport'])->name('tasksPerformance.empReport');
        Route::get('tasks-dept-report', [EmployeeTaskPerformenaceController::class, 'deptReport'])->name('tasksPerformance.deptReport');
        Route::get('tasks-analytics', [EmployeeTaskPerformenaceController::class, 'analytics'])->name('tasksPerformance.analytics');
        Route::get('tasks-board', [EmployeeTaskPerformenaceController::class, 'board'])->name('tasksPerformance.board');

        // Access & Roles (Note: Handled by AccessManagementController above)

        Route::post('/employees/auto-update', [AttendanceController::class, 'autoUpdateEmployeeExited'])
            ->name('employees.auto_update_employee');

        Route::resource('holidays', HolidayController::class);

        //Asset

        Route::resource('assets', AssetController::class);
        // routes/web.php

        Route::post('/asset-items', [AssetController::class, 'storeAssetItem'])->name('asset-items.store');
        Route::put('/asset-items/{id}', [AssetController::class, 'updateAssetItem'])->name('asset-items.update');
        Route::delete('/asset-items/{id}', [AssetController::class, 'deleteAssetItem'])->name('asset-items.destroy');
        Route::post('assets/{id}/assign', [AssetController::class, 'assign'])->name('assets.assign');

        Route::put( 'assets/{employee}/resubmit', [AssetController::class, 'resubmitUpdate'] )->name('assets.resubmit');
        Route::get('/assets/history/{employeeId}',[AssetController::class, 'history'])->name('assets.history');
        //Settings
        Route::get(
                'whatsapp-template-settings',
                [WhatsAppTemplateSettingController::class, 'index']
            )->name('whatsapp-template-settings.index');

        Route::get('whatsapp-template-settings/export', [WhatsAppTemplateSettingController::class, 'exportTemplate'])->name('whatsapp-template-settings.export');
        Route::post('whatsapp-template-settings/import', [WhatsAppTemplateSettingController::class, 'importTemplate'])->name('whatsapp-template-settings.import');

        Route::post(
            'whatsapp-template-settings',
            [WhatsAppTemplateSettingController::class, 'store']
        )->name('whatsapp-template-settings.store');

        Route::put(
            'whatsapp-template-settings/{id}',
            [WhatsAppTemplateSettingController::class, 'update']
        )->name('whatsapp-template-settings.update');

        Route::post(
            'whatsapp-template-settings/{id}/status',
            [WhatsAppTemplateSettingController::class, 'statusUpdate']
        )->name('whatsapp-template-settings.status');

        Route::delete(
            'whatsapp-template-settings/{id}',
            [WhatsAppTemplateSettingController::class, 'destroy']
        )->name('whatsapp-template-settings.destroy');


        //  Ticket
        Route::get('/ticket', [TicketController::class, 'index'])->name('ticket.index');

        // Master
        Route::post('/master/store', [TicketController::class, 'masterStore'])->name('master.store');
        Route::put('/master/update/{id}', [TicketController::class, 'masterUpdate'])
        ->name('master.update');

        Route::delete('/master/delete/{id}', [TicketController::class, 'masterDelete'])->name('master.delete');

        // Category
        Route::post('/category/store', [TicketController::class, 'categoryStore'])->name('category.store');
        Route::get('/category/edit/{id}', [TicketController::class, 'categoryEdit'])->name('category.edit');
        Route::put('/category/update/{id}', [TicketController::class, 'categoryUpdate'])->name('category.update');
        Route::delete('/category/delete/{id}', [TicketController::class, 'categoryDelete'])->name('category.delete');

        // Sub Category
        Route::post('/sub/store', [TicketController::class, 'subStore'])->name('sub.store');
        Route::put('/sub/update/{id}', [TicketController::class, 'subUpdate'])->name('sub.update');
        Route::delete('/sub/delete/{id}', [TicketController::class, 'subDelete'])->name('sub.delete');

        // PJP
        Route::get('pjp', [\App\Http\Controllers\Admin\PjpController::class, 'index'])->name('pjp.index');
        Route::post('pjp/{id}/status', [\App\Http\Controllers\Admin\PjpController::class, 'updateStatus'])->name('pjp.updateStatus');
        Route::get('/pjp/history/{id}', [\App\Http\Controllers\Admin\PjpController::class, 'history'])->name('pjp.history');

        Route::get(
        '/ticket-categories-by-master/{masterId}',
            [TicketController::class, 'getByMasterCategory']
        )->name('ticket-categories.by-master');

        Route::get('/web-inquiries', [AllWebInquiryController::class, 'adminIndex'])->name('web-inquiries.index');
        Route::post('/web-inquiries/{id}/status', [AllWebInquiryController::class, 'updateStatus'])->name('web-inquiries.updateStatus');

        Route::get('/action-trails', [ActionTrailController::class, 'index'])->name('action-trail.index');

        //Billing

         Route::get('billing',[BillingController::class, 'index'])->name('billing.index');
         Route::get('/billing/download/{id}', [BillingController::class, 'downloadBilling'])->name('billing.download');
         Route::post('/payment/get_plan', [BillingController::class, 'getPlan'])->name('payments.get_plan');

        /************route for payment start**************** */
        
        Route::post('/pricing/plan', [RazorpayController::class, 'billingPlanPayments'])
            ->name('billing_plans.payments');

        Route::post('/payment/create-order', [RazorpayController::class, 'createOrder'])
            ->name('payments.create.order');

        Route::post('/payment/verify', [RazorpayController::class, 'verifyPayment'])
            ->name('payments.verify');

        Route::get('/payment/success', [RazorpayController::class, 'success'])
            ->name('payments.success');

        Route::post('/payment/callback', [RazorpayController::class, 'callback'])
            ->name('payments.callback');
        Route::post('/clear-session', [RazorpayController::class, 'clearSession'])
            ->name('payments.clear.session');
        Route::get('/payment/invoice/{order_id}/{redirect_url?}', [RazorpayController::class, 'invoice'])
          ->name('payment.invoice');    



        Route::get('setting',[SettingController::class, 'index'])->name('setting.index');
        Route::get('setting/profile/edit', [SettingController::class, 'profileEdit'])->name('setting.profile.edit');
        Route::post('setting/profile/update', [SettingController::class, 'profileUpdate'])->name('setting.profile.update');
        Route::post('/setting/change-password', [SettingController::class, 'changePassword'])->name('setting.change-password');

        Route::post('/setting/policy/save',[SettingController::class,'savePolicy'])->name('setting.policy.save');
        Route::post('/setting/panel/update', [SettingController::class,'panelUpdate'])->name('setting.panel.update');
 
        Route::post('/setting/offer-letter/save',[SettingController::class,'saveOfferLetter'])->name('setting.offer-letter.save');
        Route::post('/setting/salary-slip/save',[SettingController::class,'saveSalarySlip'])->name('setting.salary-slip.save');
        
        Route::get('/employees/{id}/send-offer-letter-email',[EmployeeController::class, 'sendOfferLetterEmail'])->name('employees.send-offer-letter-email');
        Route::get('employees/bank-details/export',[EmployeeController::class,'exportBankDetails'])->name('employees.bank-details.export');
        
        Route::get('employees/{id}/experience-certificate', [EmployeeController::class, 'generateExperienceCertificate'])
        ->name('employees.experience-certificate');
    });

    // ── STAFF PANEL (OTP-based employee login) ─────────────────────────
    Route::prefix('staff')->name('staff.')->middleware(['auth', 'panel:staff'])->group(function () {
    
        // Employee Dashboard (redirects if super admin)
        Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');
        Route::post('/dashboard/clock-in', [EmployeeDashboardController::class, 'clockIn'])->name('clock-in');
        Route::post('/dashboard/clock-out', [EmployeeDashboardController::class, 'clockOut'])->name('clock-out');
        Route::post('/dashboard/start-break', [EmployeeDashboardController::class, 'startBreak'])->name('start-break');
        Route::post('/dashboard/end-break', [EmployeeDashboardController::class, 'endBreak'])->name('end-break');
        Route::get('/dashboard/attendance-history', [EmployeeDashboardController::class, 'attendanceHistory'])->name('attendance-history');
        Route::post('/dashboard/today-visit', [EmployeeDashboardController::class, 'submitTodayVisit'])->name('today-visit');


        Route::post('/att-update-status', [EmployeeDashboardController::class, 'attUpdateStatus'])
            ->name('att-update-status');

        // Employee Profile & Documents
        Route::get('/profile', [EmployeeDocumentController::class, 'index'])->name('profile');
        Route::post('/profile/resubmit', [EmployeeDocumentController::class, 'resubmit'])->name('profile.resubmit');
        Route::post('/profile/submit', [EmployeeDocumentController::class, 'submit'])->name('profile.submit');
        Route::post('/profile/save-agreement', [EmployeeDocumentController::class, 'saveAgreement'])->name('profile.save-agreement');

        

        // Leave Management for employees
        Route::get('leaves', [EmployeeDashboardController::class, 'myLeaves'])->name('leaves.index');
        Route::post('leaves/apply', [EmployeeDashboardController::class, 'applyLeave'])->name('leaves.apply');
        Route::post('leaves/{leave}/cancel', [EmployeeDashboardController::class, 'cancelLeave'])->name('leaves.cancel');

        // Dispute Register for employees (own disputes)
        Route::get('my-disputes', [EmployeeDashboardController::class, 'myDisputes'])->name('my_disputes.index');
        Route::post('my-disputes', [EmployeeDashboardController::class, 'submitDispute'])->name('my_disputes.store');
        Route::get('my-disputes/{dispute}', [EmployeeDashboardController::class, 'viewDispute'])->name('my_disputes.show');

        Route::post('pjp_staff/store-single', [\App\Http\Controllers\StaffAdmin\PjpController::class, 'storeSingle'])->name('pjp_staff.storeSingle');
        Route::get('pjp_staff/get-details', [\App\Http\Controllers\StaffAdmin\PjpController::class, 'getDetailsByMonth'])->name('pjp_staff.getDetails');
        Route::resource('pjp_staff', \App\Http\Controllers\StaffAdmin\PjpController::class);

        // PJP Admin
        Route::get('pjp', [\App\Http\Controllers\Admin\PjpController::class, 'index'])->name('pjp.index');
        Route::post('pjp/{id}/status', [\App\Http\Controllers\Admin\PjpController::class, 'updateStatus'])->name('pjp.updateStatus');
        Route::get('/pjp/history/{id}', [\App\Http\Controllers\Admin\PjpController::class, 'history'])->name('pjp.history');

        // Disputes (admin-level dispute management for staff with module access)
        Route::get('disputes',              [DisputeController::class, 'index'])->name('disputes.index');
        Route::post('disputes',             [DisputeController::class, 'store'])->name('disputes.store');
        Route::get('disputes/{dispute}',    [DisputeController::class, 'show'])->name('disputes.show');
        Route::put('disputes/{dispute}',    [DisputeController::class, 'update'])->name('disputes.update');


        // Staff My Dispute Chat
        Route::prefix('my-disputes/{dispute}/chats')->name('my_disputes.chats.')->group(function () {
            Route::get('/', [DisputeChatController::class, 'getStaffChats'])->name('index');
            Route::post('/', [DisputeChatController::class, 'storeStaffChat'])->name('store');
            Route::put('{chat}', [DisputeChatController::class, 'update'])->name('update');
            Route::delete('{chat}', [DisputeChatController::class, 'destroy'])->name('destroy');
        });

        // Staff Dispute Chat (Approver)
        Route::prefix('disputes/{dispute}/chats')->name('disputes.chats.')->group(function () {
            Route::get('/', [DisputeChatController::class, 'getChats'])->name('index');
            Route::post('/', [DisputeChatController::class, 'store'])->name('store');
            Route::put('{chat}', [DisputeChatController::class, 'update'])->name('update');
            Route::delete('{chat}', [DisputeChatController::class, 'destroy'])->name('destroy');
        });
    
        // broadcasts
        Route::get('/broadcasts', [EmployeeDashboardController::class, 'broadcasts'])->name('broadcasts');
        Route::post('/broadcasts/{broadcast}/read', [EmployeeDashboardController::class, 'markBroadcastRead'])->name('broadcasts.read');

        Route::get('/clients', [App\Http\Controllers\StaffAdmin\ClientController::class, 'index'])->name('clients');
        Route::get('clients/{id}/view-client', [App\Http\Controllers\StaffAdmin\ClientController::class, 'viewClient'])->name('clients.view-client');
    
        Route::post('clients/store', [ClientController::class, 'store'])->name('store');
        Route::post('clients/store-action', [ClientController::class, 'storeAction'])->name('store-action');
        Route::post('clients/store-follow-action', [ClientController::class, 'storeFollowAction'])->name('store-follow-action');
        Route::get('clients/actions/{type}', [ClientController::class, 'getActions'])->name('get-action');
            
        // Tasks
        Route::get('/tasks', [EmployeeTaskAssignmentController::class, 'index'])
            ->name('tasks.index');
        Route::post('/tasks', [EmployeeTaskAssignmentController::class, 'store'])
            ->name('tasks.store');
        Route::put('/tasks/{id}', [EmployeeTaskAssignmentController::class, 'update'])
            ->name('tasks.update');
        Route::delete('/tasks/{id}', [EmployeeTaskAssignmentController::class, 'destroy'])
            ->name('tasks.destroy');


        // Tasks new dashbaord 
        Route::get('tasks-performance', [EmployeeTaskPerformenaceController::class, 'index'])->name('tasksPerformance.index');
        Route::post('tasks-performance/store', [EmployeeTaskPerformenaceController::class, 'store'])->name('tasksPerformance.store');
        Route::get('tasks-list', [EmployeeTaskPerformenaceController::class, 'tasklist'])->name('tasksPerformance.tasklist');
        Route::get('tasks-overdue', [EmployeeTaskPerformenaceController::class, 'overdue'])->name('tasksPerformance.overdue');
        Route::get('tasks-emp-report', [EmployeeTaskPerformenaceController::class, 'empReport'])->name('tasksPerformance.empReport');
        Route::get('tasks-dept-report', [EmployeeTaskPerformenaceController::class, 'deptReport'])->name('tasksPerformance.deptReport');
        Route::get('tasks-analytics', [EmployeeTaskPerformenaceController::class, 'analytics'])->name('tasksPerformance.analytics');
        Route::get('tasks-board', [EmployeeTaskPerformenaceController::class, 'board'])->name('tasksPerformance.board');

        // ASSIGNMENT
        Route::post('/tasks/assignment/{id}', [EmployeeTaskAssignmentController::class, 'updateAssignment'])
            ->name('tasks.assignment.update');

        Route::post('/tasks/assignment/{id}/reassign', [EmployeeTaskAssignmentController::class, 'reassign'])
            ->name('tasks.assignment.reassign');


        // OPTIONAL (if using edit page)
        Route::get('/tasks/{employeeId}/{assignmentId}/edit', [EmployeeTaskAssignmentController::class, 'edit'])
            ->name('tasks.assignment.edit');

        
        //asset
        Route::get('/my-assets', [AssetController::class, 'Myindex'])->name('assets.myindex');
        Route::post('/assets/{id}/accept', [AssetController::class, 'acceptAsset'])->name('assets.accept');
        
        //  Assets (admin-level dispute management for staff with module access)
        Route::resource('assets', AssetController::class);
        

        //holidays
        Route::resource('holidays', HolidayController::class);

        
        // leave performance
        Route::get('leave-performance', [App\Http\Controllers\Admin\LeavePerfomanceController::class, 'index'])->name('leavePerformance.index');
        Route::get('leave-performance/balances', [App\Http\Controllers\Admin\LeavePerfomanceController::class, 'balances'])->name('leavePerformance.balances');
        Route::get('leave-performance/reports', [App\Http\Controllers\Admin\LeavePerfomanceController::class, 'reports'])->name('leavePerformance.reports');
        Route::get('leave-performance/lop-data', [App\Http\Controllers\Admin\LeavePerfomanceController::class, 'lopData'])->name('leavePerformance.lopData');
        Route::get('leave-performance/history', [App\Http\Controllers\Admin\LeavePerfomanceController::class, 'history'])->name('leavePerformance.history');
        Route::post('leave-performance/store', [App\Http\Controllers\Admin\LeavePerfomanceController::class, 'store'])->name('leavePerformance.store');
        Route::get('leave-performance/pending', [App\Http\Controllers\Admin\LeavePerfomanceController::class, 'pendingLeaves'])->name('leavePerformance.pending');

        Route::get('leave-performance/updateLeavesBalance', [App\Http\Controllers\Admin\LeavePerfomanceController::class, 'updateLeavesBalance'])->name('leavePerformance.updateLeavesBalance');
        

        // Attendance & Leave  (admin-level dispute management for staff with module access)
        Route::get('attendance',                      [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('attendance/mark',                [AttendanceController::class, 'mark'])->name('attendance.mark');
        Route::put('attendance/{attendance}/update-status', [AttendanceController::class, 'updateStatus'])->name('attendance.update-status');
        Route::get('attendance/leaves',               [AttendanceController::class, 'leaves'])->name('attendance.leaves');
        Route::post('attendance/leaves/{leave}/approve', [AttendanceController::class, 'approveLeave'])->name('attendance.leaves.approve');
        Route::post('attendance/leaves/{leave}/reject',  [AttendanceController::class, 'rejectLeave'])->name('attendance.leaves.reject');
        Route::post('attendance/leaves/apply',        [AttendanceController::class, 'applyLeave'])->name('attendance.leaves.apply');
        Route::post('attendance/leaves/{leave}/update-type', [AttendanceController::class, 'updateType'])->name('attendance.leaves.update-type');
        Route::post('shifttime',                [AttendanceController::class, 'shifttime'])->name('shifttime');
        Route::delete('shifttime/{shift}', [AttendanceController::class, 'deleteShift'])->name('shift.delete');
        Route::post('attendance/add-status',[AttendanceController::class, 'addStatus'])->name('attendance.add-status');
        Route::get('/attendance/late-report', [AttendanceController::class, 'lateReport'])->name('attendance.late-report');
        Route::get('attendance/leave-tracker', [AttendanceController::class, 'leaveTracker'])->name('attendance.leave-tracker');
        Route::get('attendance/employee-balance/{employee}', [AttendanceController::class, 'getEmployeeBalance'])->name('attendance.employee-balance');

        
        
        // Employees
        Route::resource('employees', EmployeeController::class);
        Route::post('employees/{employee}/send-onboarding-link', [EmployeeController::class, 'sendOnboardingLink'])->name('employees.send-link');
        Route::post('employees/{employee}/documents/upload', [EmployeeController::class, 'uploadDocument'])->name('employees.documents.upload');
        Route::delete('employees/{employee}/documents/{document}', [EmployeeController::class, 'deleteDocument'])->name('employees.documents.delete');
        Route::get('employees/{employee}/documents',             [EmployeeController::class, 'documents'])->name('employees.documents');
        Route::get('employees/documents/{document}/download',    [EmployeeController::class, 'downloadDocument'])->name('employees.documents.download');
        Route::patch('employees/documents/{document}/status',    [EmployeeController::class, 'updateDocumentStatus'])->name('employees.documents.update-status');
        Route::post('employees/toggle-login/{employee}', [EmployeeController::class, 'toggleLogin'])->name('employees.toggle-login');
        Route::get('employee/sample', [EmployeeController::class, 'downloadEmployeeSample'])->name('employees.sample');
        Route::post('employee/import', [EmployeeController::class, 'importEmployeeExcel'])->name('employees.import');
        Route::get('/employees/offer-letter/{id}', [EmployeeController::class, 'offerLetter'])->name('employees.offer.letter');
        Route::post('/employee/offer-deadline/{id}',[EmployeeController::class, 'updateOfferDeadline'])->name('employees.saveDeadline');

        // Appraisal
        Route::post('/appraisal/save', [EmployeeController::class, 'saveAppraisal'])->name('appraisal.save');
        Route::delete('/appraisal/delete/{id}',
            [EmployeeController::class,'destroyAppraisal'])
            ->name('appraisal.delete');

        // Departments
        Route::resource('departments', DepartmentController::class)->except(['show']);
        Route::post('departments/sync-counts', [DepartmentController::class, 'syncCounts'])->name('departments.sync-counts');
        
        // Communications
        Route::get('communication',       [CommunicationController::class, 'index'])->name('communication.index');
        Route::post('communication/send', [CommunicationController::class, 'send'])->name('communication.send');
        Route::post('communication/send-whatsapp', [CommunicationController::class, 'sendWhatsApp'])->name('communication.send-whatsapp');

        // Reports
        Route::get('reports',                    [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/headcount',          [ReportController::class, 'headcount'])->name('reports.headcount');
        Route::get('reports/payroll',            [ReportController::class, 'payroll'])->name('reports.payroll');
        Route::get('reports/compliance',         [ReportController::class, 'compliance'])->name('reports.compliance');
        Route::get('reports/attrition',          [ReportController::class, 'attrition'])->name('reports.attrition');
        Route::get('reports/export/{type}',      [ReportController::class, 'export'])->name('reports.export');
        
        // Document Tracker
        Route::get('document',[DocumentTrackerController::class, 'index'])->name('document.index');
        Route::post('document/{employee}/update', [DocumentTrackerController::class, 'update'])->name('document.update');


        
        // Ticket Trails
        Route::get('ticket-trails', [TicketTrailController::class, 'index'])->name('ticket-trails.index');
        Route::post('ticket-trails', [TicketTrailController::class, 'store'])->name('ticket-trails.store');
        Route::get('ticket-trails/{id}/edit', [TicketTrailController::class, 'edit'])->name('ticket-trails.edit');
        Route::put('ticket-trails/{id}/update', [TicketTrailController::class, 'update'])->name('ticket-trails.update');
        Route::delete('ticket-trails/{id}', [TicketTrailController::class, 'destroy'])->name('ticket-trails.destroy');
        Route::get('search-client-by-mobile', [TicketTrailController::class, 'searchClientByMobile'])->name('ticket-trails.search-client');
        Route::get('get-ticket-categories/{masterId}', [TicketTrailController::class, 'getCategories'])->name('ticket-trails.get-categories');
        Route::get('get-ticket-subcategories/{categoryId}', [TicketTrailController::class, 'getSubcategories'])->name('ticket-trails.get-subcategories');
        Route::get('get-ticket-descriptions', [TicketTrailController::class, 'getTicketDescriptions'])->name('ticket-trails.get-descriptions');
        Route::get('ticket-trails-export', [TicketTrailController::class, 'export'])->name('ticket-trails.export');
        Route::get('ticket-trails-history/{id}', [TicketTrailController::class, 'getHistory'])->name('ticket-trails.history');


        // performance & KRA
        Route::get('performance',                [PerformanceController::class, 'index'])->name('performance.index');
        Route::post('performance/kra',           [PerformanceController::class, 'storeKra'])->name('performance.kra.store');
        Route::put('performance/kra/{kra}',      [PerformanceController::class, 'updateKra'])->name('performance.kra.update');
        Route::get('performance/probation',      [PerformanceController::class, 'probation'])->name('performance.probation');
        Route::post('performance/probation/{e}', [PerformanceController::class, 'reviewProbation'])->name('performance.probation.review');

        // Compliance & Legal
        Route::get('compliance',                         [ComplianceController::class, 'index'])->name('compliance.index');
        Route::post('compliance/send-mass-reminder',     [ComplianceController::class, 'massReminder'])->name('compliance.mass-reminder');
        Route::post('compliance/bulk-update',            [ComplianceController::class, 'bulkUpdate'])->name('compliance.bulk-update');
        Route::post('compliance/{employee}/update',      [ComplianceController::class, 'update'])->name('compliance.update');
        Route::get('compliance/audit-trail',             [ComplianceController::class, 'auditTrail'])->name('compliance.audit');

        // Offboarding & FNF
        Route::get('offboarding',                         [OffboardingController::class, 'index'])->name('offboarding.index');
        Route::get('offboarding/fnf-check',               [OffboardingController::class, 'fnfCheck'])->name('offboarding.fnf-check'); 
        Route::post('offboarding/initiate',               [OffboardingController::class, 'initiate'])->name('offboarding.initiate');
        Route::get('offboarding/{offboarding}',           [OffboardingController::class, 'show'])->name('offboarding.show');
        Route::post('offboarding/{offboarding}/approve-fnf', [OffboardingController::class, 'approveFnf'])->name('offboarding.fnf.approve');

        
        
        // Payroll & TA
        Route::get('payroll',                            [PayrollController::class, 'index'])->name('payroll.index');
        Route::post('payroll/run',                       [PayrollController::class, 'run'])->name('payroll.run');
        Route::get('payroll/{payroll}/slip',             [PayrollController::class, 'slip'])->name('payroll.slip');
        Route::get('payroll/ta-claim',                   [PayrollController::class, 'ta'])->name('payroll.taview');
        Route::get('payroll/ta-claims',                  [PayrollController::class, 'taClaims'])->name('payroll.ta');
        Route::post('payroll/claim/{claim}/approve', [PayrollController::class, 'approveClaim'])->name('payroll.claim.approve');
        Route::post('payroll/claim/{claim}/reject',  [PayrollController::class, 'rejectClaim'])->name('payroll.claim.reject');
        Route::put('payroll/claim/{claim}', [PayrollController::class, 'updateClaimStatus'])->name('payroll.update.claim');
       
        Route::post(
            'payroll/emp-claim/{employee}/approve',
            [PayrollController::class, 'updateEmpClaimStatus']
        )->name('payroll.emp-claim.approve');
        
        Route::post(
            'payroll/emp-claim/{employee}/approve',
            [PayrollController::class, 'updateEmpClaimStatus']
        )->name('payroll.emp-claim.approve');
        Route::post(
            'payroll/emp-claim/{employee}/reject',
            [PayrollController::class, 'updateEmpClaimStatus']
        )->name('payroll.emp-claim.reject');

        Route::post('payroll/claim/{claim}/payment', [PayrollController::class, 'recordClaimPayment'])->name('payroll.claim.payment');
        Route::get('payroll/claim/{claim}/payments', [PayrollController::class, 'claimPayments'])->name('payroll.claim.payments');
        Route::put('payroll/{payroll}', [PayrollController::class, 'update'])->name('payroll.update');
        Route::post('payroll/{payroll}/payment', [PayrollController::class, 'recordPayment'])->name('payroll.payment');
        Route::get('payroll/{payroll}/payments', [PayrollController::class, 'payments'])->name('payroll.payments');
        Route::post('payroll/{payroll}/arrear', [PayrollController::class, 'storeArrear'])->name('payroll.arrear.store');
        Route::put('payroll/arrear/{arrear}', [PayrollController::class, 'updateArrear'])->name('payroll.arrear.update');
        Route::delete('payroll/arrear/{arrear}', [PayrollController::class, 'destroyArrear'])->name('payroll.arrear.destroy');
        Route::post('payroll/approve', [PayrollController::class, 'approveTa'])->name('payroll.taview.approve');
        Route::post('payroll/reject', [PayrollController::class, 'rejectTa'])->name('payroll.taview.reject');

        Route::get('payroll/lop-register', [LopRegisterController::class, 'index'])->name('payroll.lop');
        Route::post('payroll/lop-register', [LopRegisterController::class, 'store'])->name('payroll.lop.store');

        // Visits
        Route::get('visits', [App\Http\Controllers\Admin\VisitController::class, 'index'])->name('visits.index');
        Route::get('visits/month-visits', [App\Http\Controllers\Admin\VisitController::class, 'monthVisits'])->name('visits.month-visits');
        Route::get('visits/mobile-history', [App\Http\Controllers\Admin\VisitController::class, 'mobileHistory'])->name('visits.mobile-history');
        Route::get('visits/{staff_id}/{date}', [App\Http\Controllers\Admin\VisitController::class, 'show'])->name('visits.show');
           
    });

     // aLL webinquiry
    Route::get('/createstore', [AllWebInquiryController::class, 'createstore'])->name('createstore');
    Route::get('/createstore/{tenant}', [AllWebInquiryController::class, 'createstore'])->name('createstore.tenant');
    Route::post('/inquiry/send-otp', [AllWebInquiryController::class, 'sendOtp'])->name('inquiry.send-otp');
    Route::get('/inquiry/active-user', [AllWebInquiryController::class, 'activeUser'])->name('inquiry.active-user');
    Route::post('/inquiry/verify-otp', [AllWebInquiryController::class, 'verifyOtp'])->name('inquiry.verify-otp');
    Route::post('/inquiry/save-step', [AllWebInquiryController::class, 'saveStep'])->name('inquiry.save-step');
    Route::post('/inquiry/get-cities', [AllWebInquiryController::class, 'getCities'])->name('inquiry.get-cities');
    Route::post('/inquiry/resend-otp', [AllWebInquiryController::class, 'resendOtp'])->name('inquiry.resend-otp');
    
    // ── CRON JOBS ──────────────────────────────────────────────────

    
    Route::get('/cron/migrate-fsr-clients', function() {
        \Illuminate\Support\Facades\Artisan::call('app:migrate-fsr-clients');
        //return "Fsr Client to Fsr New Client command executed successfully.";
    });


    Route::get('/cron/auto-clock-out', function() {
        \Illuminate\Support\Facades\Artisan::call('app:auto-clock-out');
        return "Auto clock out command executed successfully.";
    });

    Route::get('/cron/sync-fsr-emi-pending-customer', function() {
        \Illuminate\Support\Facades\Artisan::call('emi:sync-fsr-emi-pending-customer');
        //return "sync-fsr-emi-pending-customer command executed successfully.";
    });

    Route::get('/cron/sync-fsr-emi-paid-customer', function() {
        \Illuminate\Support\Facades\Artisan::call('emi:sync-fsr-emi-paid-customer');
        //return "sync-fsr-emi-paid-customer command executed successfully.";
    });

    Route::get('/cron/send-fsr-emi-pending-whatsapp-messages', function() {
        \Illuminate\Support\Facades\Artisan::call('emi-send:send-fsr-emi-pending-whatsapp-messages');
        //return "send-fsr-emi-pending-whatsapp-messages command executed successfully.";
    });

    Route::get('/clear-log', function() {
        $logPath = storage_path('logs/laravel.log');

        if (file_exists($logPath)) {
            file_put_contents($logPath, '');
        }

        return "Laravel log cleared successfully.";
    });


    Route::get('/cron/sync-client', function() {
        \Illuminate\Support\Facades\Artisan::call('app:sync-client');
        //return "sync-client command executed successfully.";
    });