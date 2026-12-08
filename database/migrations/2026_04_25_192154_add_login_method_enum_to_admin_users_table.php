<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('admin_users', function (Blueprint $table) {
             DB::statement("
            ALTER TABLE admin_users 
            MODIFY login_method ENUM('password','otp','inactive') 
            NOT NULL DEFAULT 'otp'
        ");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admin_users', function (Blueprint $table) {
            DB::statement("
            ALTER TABLE admin_users 
            MODIFY login_method ENUM('password','otp') 
            NOT NULL DEFAULT 'otp'
        ");
        });
    }
};
