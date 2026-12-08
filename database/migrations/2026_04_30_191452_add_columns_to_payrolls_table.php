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
        Schema::table('payrolls', function (Blueprint $table) {
            $table->decimal('approved_leave_days', 10, 2)->default(0)->after('holiday_days');
            $table->decimal('compensate_days', 10, 2)->default(0)->after('approved_leave_days');
            $table->decimal('absent_days', 10, 2)->default(0)->after('compensate_days');   
            $table->integer('week_off')->default(0)->after('absent_days');             
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {            
            $table->dropColumn(['approved_leave_days', 'compensate_days', 'absent_days', 'week_off']);
        });
    }
};
