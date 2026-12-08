<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use App\Http\View\Composers\AdminLayoutComposer;

use App\Repositories\Admin\OffboardingRepositoryInterface;
use App\Repositories\Admin\OffboardingRepository;

use App\Repositories\Admin\AttendanceRepositoryInterface;
use App\Repositories\Admin\AttendanceRepository;

use App\Repositories\Admin\TaskRepositoryInterface;
use App\Repositories\Admin\TaskRepository;

use App\Repositories\Admin\AccessRepositoryInterface;
use App\Repositories\Admin\AccessRepository;

use App\Repositories\Admin\PayrollRepository;
use App\Repositories\Admin\PayrollRepositoryInterface;

use App\Repositories\Admin\WhatsAppReporitory;
use App\Repositories\Admin\WhatsAppReporitoryInterface;

use App\Repositories\Admin\EmployeeRepository;
use App\Repositories\Admin\EmployeeRepositoryInterface;

use App\Repositories\Employee\EmployeeDashboardRepository;
use App\Repositories\Employee\EmployeeDashboardRepositoryInterface;

use App\Repositories\Employee\StaffAuthRepository;
use App\Repositories\Employee\StaffRepositoryInterface;

use App\Repositories\Employee\StaffRepository;
use App\Repositories\Employee\StaffAuthRepositoryInterface;

use App\Repositories\Admin\WhatsAppTemplateSettingInterface;
use App\Repositories\Admin\WhatsAppTemplateSettingRepository;

use App\Repositories\Admin\ClientRepository;
use App\Repositories\Admin\ClientRepositoryInterface;

use App\Repositories\Policy\PolicyRepositoryInterface;
use App\Repositories\Policy\PolicyRepository;
use App\Repositories\Admin\TicketTrailRepository;
use App\Repositories\Admin\TicketTrailRepositoryInterface;


use App\Repositories\Employee\VisitRepository;
use App\Repositories\Employee\VisitRepositoryInterface;

use App\Repositories\Employee\BroadcastRepository;
use App\Repositories\Employee\BroadcastRepositoryInterface;

use App\Repositories\Employee\OnboardingRepository;
use App\Repositories\Employee\OnboardingRepositoryInterface;

use App\Repositories\Employee\TaskRepositoryApi;
use App\Repositories\Employee\TaskRepositoryInterfaceApi;

use App\Repositories\Employee\LeaveRepositoryApi;
use App\Repositories\Employee\LeaveRepositoryInterfaceApi;

use App\Repositories\Employee\EmpAttendanceRepository;
use App\Repositories\Employee\EmpAttendanceRepositoryInterface;


use App\Repositories\Admin\PjpRepository;
use App\Repositories\Admin\PjpRepositoryInterface;
use App\Repositories\Admin\ActionTrailRepository;
use App\Repositories\Admin\ActionTrailRepositoryInterface;

use App\Repositories\Admin\CustomerRepository;
use App\Repositories\Admin\CustomerRepositoryInterface;

//Payment
use App\Repositories\Payment\RazorpayRepository;
use App\Repositories\Payment\RazorpayRepositoryInterface;

//FSR
use App\Repositories\Fsr\FsrCustomerRepository;
use App\Repositories\Fsr\FsrCustomerRepositoryInterface;

use App\Repositories\Fsr\FsrWhatsAppReporitory;
use App\Repositories\Fsr\FsrWhatsAppReporitoryInterface;

use App\Repositories\Fsr\FsrActionTrailRepository;
use App\Repositories\Fsr\FsrActionTrailRepositoryInterface;

use App\Repositories\Employee\EmpDisputesRepository;
use App\Repositories\Employee\EmpDisputesRepositoryInterface;

use App\Repositories\Employee\EmpDocumentRepository;
use App\Repositories\Employee\EmpDocumentRepositoryInterface;

use App\Repositories\Fsr\FsrPlanReminderWhatsReporitory;
use App\Repositories\Fsr\FsrPlanReminderWhatsReporitoryInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PjpRepositoryInterface::class,PjpRepository::class);

        $this->app->bind(OffboardingRepositoryInterface::class, OffboardingRepository::class);

        $this->app->bind(AttendanceRepositoryInterface::class, AttendanceRepository::class);

        $this->app->bind(AccessRepositoryInterface::class, AccessRepository::class);
        
        $this->app->bind(TaskRepositoryInterface::class, TaskRepository::class);

        $this->app->bind(PayrollRepositoryInterface::class, PayrollRepository::class);

        $this->app->bind(WhatsAppReporitoryInterface::class, WhatsAppReporitory::class);

        $this->app->bind(EmployeeRepositoryInterface::class, EmployeeRepository::class);
        $this->app->bind(EmployeeDashboardRepositoryInterface::class, EmployeeDashboardRepository::class);
        $this->app->bind(StaffRepositoryInterface::class, StaffRepository::class);
        $this->app->bind(StaffAuthRepositoryInterface::class, StaffAuthRepository::class);

        $this->app->bind(ClientRepositoryInterface::class, ClientRepository::class);

        $this->app->bind(WhatsAppTemplateSettingInterface::class, WhatsAppTemplateSettingRepository::class);
        $this->app->bind(PolicyRepositoryInterface::class, PolicyRepository::class);
     
        $this->app->bind(TicketTrailRepositoryInterface::class, TicketTrailRepository::class);
        $this->app->bind(VisitRepositoryInterface::class, VisitRepository::class);
        $this->app->bind(BroadcastRepositoryInterface::class, BroadcastRepository::class);
        $this->app->bind(OnboardingRepositoryInterface::class, OnboardingRepository::class);
        $this->app->bind(TaskRepositoryInterfaceApi::class, TaskRepositoryApi::class);
        $this->app->bind(LeaveRepositoryInterfaceApi::class, LeaveRepositoryApi::class);

        $this->app->bind(ActionTrailRepositoryInterface::class,ActionTrailRepository::class);
          
        $this->app->bind(CustomerRepositoryInterface::class,CustomerRepository::class);

        $this->app->bind(
            RazorpayRepositoryInterface::class,
            RazorpayRepository::class
        );

        // FSR
        $this->app->bind(FsrCustomerRepositoryInterface::class,FsrCustomerRepository::class);
        $this->app->bind(FsrActionTrailRepositoryInterface::class,FsrActionTrailRepository::class);
        $this->app->bind(FsrWhatsAppReporitoryInterface::class,FsrWhatsAppReporitory::class);
        
        $this->app->bind(EmpAttendanceRepositoryInterface::class,EmpAttendanceRepository::class);
        $this->app->bind(EmpDisputesRepositoryInterface::class,EmpDisputesRepository::class); 

        $this->app->bind(FsrPlanReminderWhatsReporitoryInterface::class,FsrPlanReminderWhatsReporitory::class);


         $this->app->bind(EmpDocumentRepositoryInterface::class,EmpDocumentRepository::class
    );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Use custom pagination view
        Paginator::defaultView('vendor.pagination.custom');

        // Register Blade directives for permission checking
        Blade::if('can', function (string $action, string $module) {
            $user = auth()->user();
            return $user && $user->canDo($action, $module);
        });

        Blade::if('cannot', function (string $action, string $module) {
            $user = auth()->user();
            return !$user || $user->cannotDo($action, $module);
        });

        Blade::if('hasrole', function (string ...$roles) {
            $user = auth()->user();
            return $user && $user->hasRole(...$roles);
        });

        // Share variables across all admin views
        View::composer('layouts.admin', AdminLayoutComposer::class);
    }
}
