<?php

namespace App\Repositories\Employee;

use App\Models\AdminUser;
use Illuminate\Http\Request;

interface StaffAuthRepositoryInterface
{
    /**
     * Find user by mobile number
     */
    public function findUserByMobile(string $mobile): ?AdminUser;

    /**
     * Generate and store OTP (Cache + DB)
     */
    public function generateAndStoreOtp(AdminUser $user, Request $request): string;

    /**
     * Send OTP via SMS with WhatsApp fallback
     */
    public function sendOtpNotification(string $mobile, string $otp, string $tenantName): bool;

    /**
     * Verify OTP from cache
     */
    public function verifyOtp(string $mobile, string $otp): bool;

    /**
     * Clear OTP from cache
     */
    public function clearOtp(string $mobile): void;

    /**
     * Get required fields info for API documentation
     */
    public function getRequiredFields(string $endpoint): array;
}