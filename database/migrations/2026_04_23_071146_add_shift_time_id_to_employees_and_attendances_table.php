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
        // employees table me column add
        Schema::table('employees', function (Blueprint $table) {
            $table->unsignedBigInteger('shift_time_id')
                    ->default(1) 
                  ->after('department');
        });

        // attendances table me column add
        Schema::table('attendances', function (Blueprint $table) {
            $table->unsignedBigInteger('shift_time_id')
                    ->default(1)
                  ->after('employee_id');
        });
    }

    public function down(): void
    {
        // rollback
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('shift_time_id');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('shift_time_id');
        });
    }
};
