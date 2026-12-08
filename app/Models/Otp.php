<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Otp extends Model
{
    use HasFactory;

    protected $fillable = [
         'tenant_id',
        'mobile',
        'otp',
        'expires_at',
        'is_used',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_used' => 'boolean',
    ];

    /**
     * Check if OTP is expired
     */
    public function isExpired(): bool
    {
        return now()->greaterThan($this->expires_at);
    }

    /**
     * Check if OTP is valid
     */
    public function isValid(): bool
    {
        return !$this->is_used && !$this->isExpired();
    }

    /**
     * Mark OTP as used
     */
    public function markAsUsed(): void
    {
        $this->update(['is_used' => true]);
    }

    /**
     * Generate OTP for a mobile number
     */
    public static function generate(string $mobile): string
    {
        $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Invalidate previous OTPs for this mobile
        self::where('mobile', $mobile)
            ->where('is_used', false)
            ->update(['is_used' => true]);
        
        // Create new OTP
        self::create([
            'mobile' => $mobile,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(10),
        ]);
        
        return $otp;
    }

    /**
     * Verify OTP for a mobile number
     */
    public static function verify(string $mobile, string $otp): bool
    {
        $otpRecord = self::where('mobile', $mobile)
            ->where('otp', $otp)
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->first();
        
        if ($otpRecord) {
            $otpRecord->markAsUsed();
            return true;
        }
        
        return false;
    }
}
