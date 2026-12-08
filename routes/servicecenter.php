<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceCenter\AdminController;
use App\Http\Controllers\ServiceCenter\AuthController;
use App\Http\Controllers\ServiceCenter\ServiceCenterController;
use App\Http\Controllers\ServiceCenter\EngineerController;
use App\Http\Controllers\ServiceCenter\TicketController;
use App\Http\Controllers\ServiceCenter\PartApprovalController;
use App\Http\Controllers\ServiceCenter\CategoriesController;
use App\Http\Controllers\ServiceCenter\ProductCategoryController;

use App\Http\Controllers\ServiceCenter\ProductController;
use App\Http\Controllers\ServiceCenter\SerialNoController;

// Service Center Routes
use App\Http\Controllers\ServiceCenter\SC\SCDashboardController;
use App\Http\Controllers\ServiceCenter\SC\SCTicketController;
use App\Http\Controllers\ServiceCenter\SC\SCEngineerController;



// Service Center Engineer Routes
use App\Http\Controllers\ServiceCenter\Engineer\EnDashaboardController;
use App\Http\Controllers\ServiceCenter\Engineer\EnTicketController;


Route::prefix('service-center')->group(function () {
 
    Route::post('/logout', [AuthController::class, 'logout'])->name('service-center.logout');


    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->group(function () {

        Route::get('/', [AuthController::class, 'adminLogin'])
            ->name('service-center.admin.login');

        Route::get('/login', [AuthController::class, 'adminLogin'])
            ->name('service-center.admin.login');    
         Route::get('/track/{serial_no}', [SerialNoController::class, 'publicDetails'])->name('service-center.admin.public.serial.details');    
        // Route::post('/login', [AuthController::class, 'loginAdmin'])
        //     ->name('service-center.admin.login.submit');


        
        Route::middleware(['auth', 'panel:admin'])->group(function () {
        
            Route::get('/dashboard', [AdminController::class, 'dashboard'])
                ->name('service-center.admin.dashboard');
                
            // Route::get('/tickets', [TicketController::class, 'index'])
            //     ->name('service-center.admin.tickets');

            Route::get('/tickets/', [TicketController::class, 'index'])->name('service-center.admin.tickets');
            Route::post('/tickets/', [TicketController::class, 'store'])->name('service-center.admin.tickets.store');     
            Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('service-center.admin.tickets.show');
            Route::put('/tickets/{ticket}', [TicketController::class, 'update'])->name('service-center.admin.tickets.update');
            Route::put('/tickets-admin-note/{ticket}', [TicketController::class, 'updateAdminNote'])->name('service-center.admin.tickets.update-admin-note');
            Route::post('/tickets/{ticket}/reassign-center', [TicketController::class, 'reassignServiceCenter'])->name('service-center.admin.tickets.reassign-center');
            Route::post('/tickets/{ticket}/reassign-engineer', [TicketController::class, 'reassignEngineer'])->name('service-center.admin.tickets.reassign-engineer');
            Route::post('/tickets/{ticket}/close', [TicketController::class, 'closeTicket'])->name('service-center.admin.tickets.close');    
                        
            Route::get('/part-approvals', [PartApprovalController::class, 'index'])->name('service-center.admin.part-approvals');

            // Route::get('/service-center', [ServiceCenterController::class, 'index'])
            //     ->name('service-center.admin.service-center');
             // Service Centers
            Route::get('/service-centers', [ServiceCenterController::class, 'index'])->name('service-center.admin.service-center');
            Route::post('service-centers', [ServiceCenterController::class, 'store'])->name('service-center.admin.service-center.store');
            Route::delete('service-centers/{serviceCenter}', [ServiceCenterController::class, 'destroy'])->name('service-center.admin.service-center.destroy');
            Route::patch('service-centers/{serviceCenter}/toggle-status', [ServiceCenterController::class, 'toggleStatus'])->name('service-centers.admin.toggle-status');

            Route::get('/engineers', [EngineerController::class, 'index'])->name('service-center.admin.engineers');
            Route::post('engineers', [EngineerController::class, 'store'])->name('service-center.admin.engineers.store');
            Route::delete('engineers/{engineers}', [EngineerController::class, 'destroy'])->name('service-center.admin.engineers.destroy');
            Route::patch('engineers/{engineers}/toggle-status', [EngineerController::class, 'toggleStatus'])->name('service-centers.admin.engineers.toggle-status');



                
            // Route::get('/engineers', [EngineerController::class, 'index'])
            //     ->name('service-center.admin.engineers');
            
            // working done category start
            Route::get('/categories', [CategoriesController::class, 'index'])->name('service-center.admin.categories');
            Route::post('/categories', [CategoriesController::class, 'store'])->name('service-center.admin.categories.store');  
            Route::get('categories', [CategoriesController::class, 'index'])->name('service-center.admin.categories');
            Route::put('categories/{category}', [CategoriesController::class, 'update'])->name('service-center.admin.categories.update');
            Route::delete('categories/{category}', [CategoriesController::class, 'destroy'])->name('service-center.admin.categories.destroy');
            Route::post('categories/{category}/sub-categories', [CategoriesController::class, 'storeSubCategory'])->name('service-center.admin.categories.sub.store');
            Route::put('sub-categories/{subCategory}', [CategoriesController::class, 'updateSubCategory'])->name('service-center.admin.categories.sub.update');
            Route::delete('sub-categories/{subCategory}', [CategoriesController::class, 'destroySubCategory'])->name('service-center.admin.categories.sub.destroy');
            // working done category end
      
            // Route::get('/product-catalog', [ProductController::class, 'index'])
            //     ->name('service-center.admin.product-catalog');

             // working done Product catalog (BOM)
            Route::get('product-catalog', [ProductController::class, 'index'])->name('service-center.admin.product-catalog');
            Route::get('products/create', [ProductController::class, 'create'])->name('service-center.admin.products.create');
            Route::post('products', [ProductController::class, 'store'])->name('service-center.admin.products.store');
            Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('service-center.admin.products.edit');
            Route::put('products/{product}', [ProductController::class, 'update'])->name('service-center.admin.products.update');
            Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('service-center.admin.products.destroy');
            Route::get('categories/{category}/sub-categories.json', [ProductController::class, 'subCategoriesFor'])->name('service-center.admin.products.sub-categories-json');  
            Route::get('products/subcategories/{categoryId}', [ProductController::class, 'getSubcategories'])
                ->name('service-center.admin.products.subcategories');
            // working done Product catalog (BOM)

             // ==========================================
                // Serial Records & Bulk Generation Routes
            // ==========================================
            Route::get('serials', [SerialNoController::class, 'index'])
                ->name('service-center.admin.serialno-records');
                
            Route::get('serialno-last', [SerialNoController::class, 'getLastSerial'])
                ->name('service-center.admin.serialno-last');    
                            
            Route::get('/serialno-generate', [SerialNoController::class, 'serialNoGenerate'])
            ->name('service-center.admin.serialno-generate');    

            Route::post('serials/bulk-generate', [SerialNoController::class, 'bulkGenerate'])
                ->name('service-center.admin.serialno-generate.store');

            Route::patch('serials/{serial}/status', [SerialNoController::class, 'updateStatus'])
                ->name('service-center.admin.serials.update-status');

            Route::get('serials/export', [SerialNoController::class, 'exportCsv'])
                ->name('service-center.admin.serials.export');

    

            Route::post('/logout', [AdminController::class, 'logout'])
            ->name('service-center.admin.logout');

        });

    });

    /*
    |--------------------------------------------------------------------------
    | Service Center Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('sc')->group(function () {

        Route::get('/login', [AuthController::class, 'scLogin'])
            ->name('service-center.sc.login');

        Route::post('/login', [AuthController::class, 'doLogin'])
            ->name('service-center.sc.login.submit');
         
        
        Route::middleware(['panel:service-center'])->group(function () {
           
            Route::get('/dashboard', [SCDashboardController::class, 'dashboard'])
                ->name('service-center.sc.dashboard');

            Route::post('/logout', [AuthController::class, 'logout'])
                ->name('service-center.sc.logout');


            Route::get('/tickets/', [SCTicketController::class, 'index'])->name('service-center.sc.tickets');
            Route::post('/tickets/', [SCTicketController::class, 'store'])->name('service-center.sc.tickets.store');     
            Route::get('/tickets/{ticket}', [SCTicketController::class, 'show'])->name('service-center.sc.tickets.show');
            Route::put('/tickets/{ticket}', [SCTicketController::class, 'update'])->name('service-center.sc.tickets.update');
            Route::put('/tickets-sc-note/{ticket}', [SCTicketController::class, 'updateSCNote'])->name('service-center.sc.tickets.update-sc-note');
            Route::post('/tickets/{ticket}/reassign-center', [SCTicketController::class, 'reassignServiceCenter'])->name('service-center.sc.tickets.reassign-center');
            Route::post('/tickets/{ticket}/reassign-engineer', [SCTicketController::class, 'reassignEngineer'])->name('service-center.sc.tickets.reassign-engineer');
            Route::post('/tickets/{ticket}/close', [SCTicketController::class, 'closeTicket'])->name('service-center.sc.tickets.close');   
            
            
            Route::get('/engineers', [SCEngineerController::class, 'index'])->name('service-center.sc.engineers');
            Route::post('engineers', [SCEngineerController::class, 'store'])->name('service-center.sc.engineers.store');
            Route::delete('engineers/{engineers}', [SCEngineerController::class, 'destroy'])->name('service-center.sc.engineers.destroy');
            Route::patch('engineers/{engineers}/toggle-status', [SCEngineerController::class, 'toggleStatus'])->name('service-centers.sc.engineers.toggle-status');
          
        });

    });

    /*
    |--------------------------------------------------------------------------
    | Engineer Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('engineer')->group(function () {

        Route::get('/login', [AuthController::class, 'scLogin'])
            ->name('service-center.engineer.login');

        Route::post('/login', [AuthController::class, 'doLogin'])
            ->name('service-center.engineer.login.submit');
       
        Route::middleware(['panel:service-center'])->group(function () {
           
        
            Route::get('/dashboard', [EnDashaboardController::class, 'dashboard'])
                ->name('service-center.engineer.dashboard');

            Route::post('/logout', [AuthController::class, 'logout'])
                ->name('service-center.engineer.logout');

            Route::get('/tickets/', [EnTicketController::class, 'index'])->name('service-center.engineer.tickets');
            Route::post('/tickets/', [EnTicketController::class, 'store'])->name('service-center.engineer.tickets.store');     
            Route::get('/tickets/{ticket}', [EnTicketController::class, 'show'])->name('service-center.engineer.tickets.show');
            Route::put('/tickets/{ticket}', [EnTicketController::class, 'update'])->name('service-center.engineer.tickets.update');
            Route::put('/tickets-sc-note/{ticket}', [EnTicketController::class, 'updateSCNote'])->name('service-center.engineer.tickets.update-sc-note');
            Route::post('/tickets/{ticket}/reassign-center', [EnTicketController::class, 'reassignServiceCenter'])->name('service-center.engineer.tickets.reassign-center');
            Route::post('/tickets/{ticket}/reassign-engineer', [EnTicketController::class, 'reassignEngineer'])->name('service-center.engineer.tickets.reassign-engineer');
            Route::post('/tickets/{ticket}/close', [EnTicketController::class, 'closeTicket'])->name('service-center.engineer.tickets.close');    
          
        });

    });

});