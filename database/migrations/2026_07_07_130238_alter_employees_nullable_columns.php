<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('full_name')->nullable()->change();        
            $table->string('email')->nullable()->change();          
            $table->string('employee_code')->nullable()->change();
            $table->string('position')->nullable()->change();
            $table->string('department')->nullable()->change();
            $table->string('date_of_joining')->nullable()->change();
            $table->string('employment_type')->default('Full-Time')->change();    
            $table->string('reporting_manager_id')->nullable()->change();
            $table->string('status')->default('upcoming')->change();  
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {            
            $table->string('full_name')->nullable(false)->change();        
            $table->string('email')->nullable(false)->change();          
            $table->string('employee_code')->nullable(false)->change();
            $table->string('position')->nullable(false)->change();
            $table->string('department')->nullable(false)->change();
            $table->string('date_of_joining')->nullable(false)->change();
            $table->string('employment_type')->default('Full-Time')->change();    
            $table->string('reporting_manager_id')->nullable(false)->change();
            $table->string('status')->default('upcoming')->change();
        });
    }
};
