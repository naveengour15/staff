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
             $table->string('pf_number')->nullable()->after('gross_salary');
            $table->string('uan_number')->nullable()->after('pf_number');
            $table->string('esic_number')->nullable()->after('uan_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'pf_number',
                'uan_number',
                'esic_number',
            ]);
        });
    }
};
