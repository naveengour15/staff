<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $apiKey;
    protected $senderId;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.sms.api_key');
        $this->senderId = config('services.sms.sender_id');
        $this->baseUrl = rtrim(config('services.sms.base_url'), '/');
    }

    /**
     * Send OTP via SMS
     * 
     * @param string $mobile Mobile number with country code
     * @param string $otp 6-digit OTP
     * @return bool
     */
    public function sendOtp(string $mobile, string $otp): bool
    {
        if (empty($this->apiKey) || empty($this->baseUrl)) {
            Log::warning('SMS configuration not set. OTP logged instead.', ['mobile' => $mobile, 'otp' => $otp]);
            return false;
        }
        $message = "Your OTP for {$otp} is Chaloonline. Do not share this OTP with anyone. - Team Chalo Online.";

        // Clean mobile number (remove +, -, spaces)
        $cleanMobile = preg_replace('/[^0-9]/', '', $mobile);

        try {
            // Generic SMS API format - adjust as per your SMS provider's API
            $response = Http::get($this->baseUrl, [
                'apikey' => $this->apiKey,
                'sender' => $this->senderId,
                'mobile' => $cleanMobile,
                'message' => $message,
                'format' => 'json',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                // Log success for debugging
                Log::info('SMS sent successfully', [
                    'mobile' => $cleanMobile,
                    'response' => $data,
                ]);

                // Adjust this check based on your SMS provider's response format
                return isset($data['status']) && ($data['status'] === 'success' || $data['status'] === '1');
            }

            Log::error('SMS API request failed', [
                'mobile' => $cleanMobile,
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            return false;
        } catch (\Exception $e) {
            Log::error('SMS sending failed', [
                'mobile' => $cleanMobile,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Send custom message via SMS
     * 
     * @param string $mobile Mobile number with country code
     * @param string $message Message content
     * @return bool
     */
    public function sendMessage(string $mobile, string $message): bool
    {
        if (empty($this->apiKey) || empty($this->baseUrl)) {
            Log::warning('SMS configuration not set.', ['mobile' => $mobile]);
            return false;
        }

        $cleanMobile = preg_replace('/[^0-9]/', '', $mobile);

        try {
            $response = Http::get($this->baseUrl, [
                'apikey' => $this->apiKey,
                'sender' => $this->senderId,
                'mobile' => $cleanMobile,
                'message' => $message,
                'format' => 'json',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                Log::info('SMS sent successfully', [
                    'mobile' => $cleanMobile,
                    'response' => $data,
                ]);

                return isset($data['status']) && ($data['status'] === 'success' || $data['status'] === '1');
            }

            Log::error('SMS API request failed', [
                'mobile' => $cleanMobile,
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            return false;
        } catch (\Exception $e) {
            Log::error('SMS sending failed', [
                'mobile' => $cleanMobile,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
