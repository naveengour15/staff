<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fsr_customers', function (Blueprint $table) {
            $table->string('token')->nullable()->after('status'); // Change 'password' to the desired column
            $table->datetime('last_login_at')->nullable()->after('token');
        });
    }

    public function down(): void
    {
        Schema::table('fsr_customers', function (Blueprint $table) {
            $table->dropColumn(['token', 'last_login_at']);
        });
    }
};
