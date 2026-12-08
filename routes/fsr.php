<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Fsr\FsrController;
use App\Http\Controllers\Fsr\FsrClientController;

Route::prefix('superadmin/fsr')
    ->middleware(['auth', 'panel:admin'])
    ->group(function () {

        Route::get('/dashboard', [FsrController::class, 'dashboard'])
            ->name('superadmin.fsr.dashboard');

        Route::get('/clients', [FsrClientController::class, 'index'])->name('superadmin.fsr.clients.index');
        Route::get('/clients/export', [FsrClientController::class, 'export'])->name('superadmin.fsr.clients.export');
        Route::post('/clients/import', [FsrClientController::class, 'import'])->name('superadmin.fsr.clients.import');
        Route::post('/clients/store', [FsrClientController::class, 'store'])->name('superadmin.fsr.clients.store');
        Route::get('/clients/{id}/edit', [FsrClientController::class, 'edit'])->name('superadmin.fsr.clients.edit');
        Route::post('/clients/{id}/update', [FsrClientController::class, 'update'])->name('superadmin.fsr.clients.update');
        Route::delete('/clients/{id}', [FsrClientController::class, 'destroy'])->name('superadmin.fsr.clients.destroy');
        Route::get('/get-countries', [FsrClientController::class, 'getCountries'])->name('superadmin.fsr.get-countries');
        Route::get('/get-states/{countryId}', [FsrClientController::class, 'getStates'])->name('superadmin.fsr.get-states');
        Route::get('/get-cities/{stateId}', [FsrClientController::class, 'getCities'])->name('superadmin.fsr.get-cities');


        Route::get('/customers/customers', [FsrController::class, 'customers'])
            ->name('superadmin.fsr.customers');

        Route::get('/customers/details', [FsrController::class, 'details'])
            ->name('superadmin.fsr.details');

 
        Route::get('/whatsapp/whatsapp', [FsrController::class, 'whatsapp'])
            ->name('superadmin.fsr.whatsapp');

        Route::get('/recoverylog/index', [FsrController::class, 'recoverylog'])
            ->name('superadmin.fsr.recoverylog');
            
        Route::get('/sendlog/index', [FsrController::class, 'sendlog'])->name('superadmin.fsr.sendlog');
        
         Route::get('/customers/{customerId}/notifications',[FsrController::class, 'getCustomerNotifications'])->name('superadmin.fsr.customers.notifications'); 
         
         Route::get('/sendReport/index', [FsrController::class, 'sendReport'])->name('superadmin.fsr.sendReport');
         // Report Page
    
    // AJAX: Load Report Data
        Route::get('/sendReport/load-data', [FsrController::class, 'loadReportData'])
            ->name('superadmin.fsr.sendReport.load-data');

         // 🆕 Generate Report Button Action
         // 🆕 Generate Report - Direct Hit
        Route::get('/sendReport/generate', [FsrController::class, 'createMessageReportCount'])
        ->name('superadmin.fsr.sendReport.generate');    
        Route::get('/sendReport/repeat-list', [FsrController::class, 'getRepeatMessageList'])->name('superadmin.fsr.sendReport.repeat-list');
      Route::get('/recent-notifications', [FsrController::class, 'recentNotifications'])->name('superadmin.fsr.recentNotifications');
        Route::get('/clients/channel-balance/{id}', [FsrClientController::class, 'channelBalance'])->name('superadmin.fsr.clients.channel-balance');
      
  

       Route::get('/master-distributor', [FsrClientController::class, 'masterDistributor'])->name('superadmin.fsr.clients.master-distributor');

        Route::get('/national-distributor', [FsrClientController::class, 'nationalDistributor'])->name('superadmin.fsr.clients.national-distributor');

        Route::get('/super-distributor', [FsrClientController::class, 'superDistributor'])->name('superadmin.fsr.clients.super-distributor');

        Route::get('/distributor', [FsrClientController::class, 'distributor'])->name('superadmin.fsr.clients.distributor');

        Route::get('/fos', [FsrClientController::class, 'fos'])->name('superadmin.fsr.clients.fos');

        Route::get('/retailer', [FsrClientController::class, 'retailer'])->name('superadmin.fsr.clients.retailer');

        Route::get('/mini-retailer', [FsrClientController::class, 'miniRetailer'])->name('superadmin.fsr.clients.mini-retailer');
      
        Route::get('clients/view-details/{roleId}',[FsrClientController::class, 'viewDetails'])->name('superadmin.fsr.clients.view-details');
      
        
        }); 