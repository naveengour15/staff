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
        Schema::table('tenants', function (Blueprint $table) {

            $table->time('half_day_time')
                ->default('04:30:00')
                ->after('paid');

            $table->time('full_day_time')
                ->default('07:30:00')
                ->after('half_day_time');

            $table->decimal('max_paid_leave_apply', 5, 2)
                ->default(2.00)
                ->after('full_day_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn([
                'half_day_time',
                'full_day_time',
                'max_paid_leave_apply',
            ]);
        });
    }
};