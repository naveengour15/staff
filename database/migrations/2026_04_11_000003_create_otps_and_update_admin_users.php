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
        // OTP table for storing login OTPs
        Schema::create('otps', function (Blueprint $table) {
            $table->id();
            $table->string('mobile')->index();
            $table->string('otp');
            $table->timestamp('expires_at');
            $table->boolean('is_used')->default(false);
            $table->timestamps();
            
            $table->index(['mobile', 'is_used']);
        });

        // Update admin_users for OTP login and manual access control
        Schema::table('admin_users', function (Blueprint $table) {
            // Login method restriction
            $table->enum('login_method', ['password', 'otp'])->default('otp')->after('mobile');
            
            // Manual module access (JSON)
            $table->json('manual_module_access')->nullable()->after('role_id');
            
            // Enable/disable login
            $table->boolean('can_login')->default(false)->after('is_active');
            
            // OTP enabled flag
            $table->boolean('otp_enabled')->default(true)->after('can_login');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otps');
        
        Schema::table('admin_users', function (Blueprint $table) {
            $table->dropColumn(['login_method', 'manual_module_access', 'can_login', 'otp_enabled']);
        });
    }
};
