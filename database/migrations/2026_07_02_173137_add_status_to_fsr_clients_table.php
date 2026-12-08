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
        Schema::table('fsr_clients', function (Blueprint $table) {
            Schema::table('fsr_clients', function (Blueprint $table) {
                $table->enum('status', ['active', 'inactive'])
                    ->default('active')
                    ->after('total_balance'); // Replace with the column after which you want to add it
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('fsr_clients', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
