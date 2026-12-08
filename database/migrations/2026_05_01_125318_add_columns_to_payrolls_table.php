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
            
            $table->integer('total_week_off')->default(0)->after('week_off');      
            $table->integer('total_holiday_days')->default(0)->after('holiday_days');  
            $table->decimal('total_compensate_days', 10, 2)->default(0)->after('compensate_days');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
             $table->dropColumn(['total_week_off', 'total_holiday_days', 'total_compensate_days']);
        });
    }
};
