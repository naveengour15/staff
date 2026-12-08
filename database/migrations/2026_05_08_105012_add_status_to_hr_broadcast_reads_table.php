<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hr_broadcast_reads', function (Blueprint $table) {
            $table->enum('status', ['accept', 'reject'])
                  ->default('accept')
                  ->after('employee_id');
        });
    }

    public function down(): void
    {
        Schema::table('hr_broadcast_reads', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};