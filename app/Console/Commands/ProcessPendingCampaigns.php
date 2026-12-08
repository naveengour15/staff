<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Exception;

class ProcessPendingCampaigns extends Command
{
    protected $signature = 'campaigns:process-pending';
    protected $description = 'Process pending campaign messages (WhatsApp, SMS, Email) in background';

    public function handle()
    {
        $this->info('Checking for pending campaign logs...');

        // 1. Ek baar me 50 logs process karein taaki server timeout na ho
        $pendingLogs = DB::table('campaign_logs')
            ->where('status', 'pending')
            ->limit(50)
            ->get();

        if ($pendingLogs->isEmpty()) {
            $this->info('No pending messages to process. Everything is up to date.');
            return Command::SUCCESS;
        }

        $this->info("Processing {$pendingLogs->count()} pending messages...");
        
        $set = DB::table('lead_settings')->first();
        if (!$set) {
            $this->error('Lead settings (API keys) configure nahi hain! Skipping.');
            return Command::FAILURE;
        }

        $processedCampIds = [];

        foreach ($pendingLogs as $log) {
            $lead = DB::table('leads')->where('id', $log->lead_id)->first();
            $campaign = DB::table('campaigns')->where('id', $log->campaign_id)->first();
            
            if (!$lead || !$campaign) {
                $this->warn("Lead or Campaign not found for log ID: {$log->id}");
                continue;
            }

            $tpl = DB::table('lead_templates')->where('id', $campaign->template_id)->first();
            if (!$tpl) {
                $this->warn("Template not found for campaign ID: {$campaign->id}");
                continue;
            }

            // 2. Message ko phir se format karein
            $contactName = $lead->contact_name ?: $lead->business_name;
            $body = str_replace(
                ['{name}', '{business_name}', '{phone}', '{email}', '{city}'],
                [$contactName, $lead->business_name, $lead->phone, $lead->email, $lead->city],
                $tpl->body
            );
            $subject = str_replace(
                ['{name}', '{business_name}'],
                [$contactName, $lead->business_name],
                $tpl->subject ?? ''
            );

            $status = 'failed';
            $errMsg = '';

            try {
                // 3. Actual API Call (Ab $this-> ka use karke internal method call ho raha hai)
                if ($log->channel === 'whatsapp') {
                    $vars = [
                        'name' => $contactName, 
                        'business_name' => $lead->business_name, 
                        'phone' => $lead->phone, 
                        'email' => $lead->email, 
                        'city' => $lead->city
                    ];
                    $r = $this->sendWhatsApp($lead->phone, $body, $set, $tpl, $vars);
                    $status = $r['success'] ? 'sent' : 'failed';
                    $errMsg = $r['error'] ?? '';

                } elseif ($log->channel === 'sms') {
                    $r = $this->sendSMS($lead->phone, $body, $set);
                    $status = $r['success'] ? 'sent' : 'failed';
                    $errMsg = $r['error'] ?? '';

                } elseif ($log->channel === 'email') {
                    $r = $this->sendEmail($lead->email, $subject, $body, $set);
                    $status = $r['success'] ? 'sent' : 'failed';
                    $errMsg = $r['error'] ?? '';
                }

                // 4. Log update karein
                DB::table('campaign_logs')->where('id', $log->id)->update([
                    'status' => $status,
                    'error_msg' => $errMsg ? substr($errMsg, 0, 1000) : null,
                    'updated_at' => now()
                ]);

                $this->info("✓ Log ID {$log->id} processed: {$status}");

            } catch (Exception $e) {
                DB::table('campaign_logs')->where('id', $log->id)->update([
                    'status' => 'failed',
                    'error_msg' => substr($e->getMessage(), 0, 1000),
                    'updated_at' => now()
                ]);
                $this->error("✗ Log ID {$log->id} failed: " . $e->getMessage());
            }

            $processedCampIds[] = $log->campaign_id;
        }

        // 5. Jin campaigns ke saare logs process ho gaye, unka status 'completed' aur counts update karein
        $processedCampIds = array_unique($processedCampIds);
        foreach ($processedCampIds as $campId) {
            $pendingCount = DB::table('campaign_logs')->where('campaign_id', $campId)->where('status', 'pending')->count();
            
            if ($pendingCount === 0) {
                $sentCount = DB::table('campaign_logs')->where('campaign_id', $campId)->where('status', 'sent')->count();
                $failedCount = DB::table('campaign_logs')->where('campaign_id', $campId)->where('status', 'failed')->count();
                
                DB::table('campaigns')->where('id', $campId)->update([
                    'total_sent' => $sentCount,
                    'failed'     => $failedCount,
                    'status'     => 'completed',
                    'updated_at' => now()
                ]);
                
                $this->info("🏁 Campaign ID {$campId} marked as completed.");
            }
        }

        $this->info('✅ Batch processing completed successfully.');
        return Command::SUCCESS;
    }

    // ==========================================
    // INTERNAL SENDING METHODS
    // ==========================================

    public function sendWhatsApp($phone, $message, $set, $tpl, $vars = []) 
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($phone) === 10) $phone = '91' . $phone;

        $apiType = $set->wa_api_type ?? 'meta';

        if ($apiType === 'meta') {
            if (empty($set->wa_phone_number_id) || empty($set->wa_access_token)) {
                return ['success' => false, 'error' => 'Meta API: Phone Number ID aur Access Token required hain.'];
            }

            $waTemplateName = $tpl->wa_template_name ?? '';
            $waLanguage     = $tpl->wa_language ?: 'en';

            if (!empty($waTemplateName)) {
                $originalBody = $tpl->body ?? '';

                $data = [
                    'messaging_product' => 'whatsapp',
                    'recipient_type'    => 'individual',
                    'to'                => $phone,
                    'type'              => 'template',
                    'template'          => [
                        'name'     => $waTemplateName,
                        'language' => ['code' => $waLanguage],
                    ],
                ];

                $parameters = [];
                if (preg_match_all('/\{([a-z_]+)\}/i', $originalBody, $matches)) {
                    foreach ($matches[1] as $varName) {
                        $val = $vars[$varName] ?? '';
                        $parameters[] = [
                            'type'           => 'text',
                            'parameter_name' => $varName,
                            'text'           => (string) substr($val, 0, 1024)
                        ];
                    }
                }

                if (!empty($parameters)) {
                    $data['template']['components'] = [
                        [
                            'type'       => 'body',
                            'parameters' => $parameters,
                        ],
                    ];
                }
            } else {
                $data = [
                    'messaging_product' => 'whatsapp',
                    'to'                => $phone,
                    'type'              => 'text',
                    'text'              => ['body' => $message],
                ];
            }

            Log::info('Meta API Payload: ' . json_encode($data));

            $response = Http::withoutVerifying()
                ->withToken($set->wa_access_token)
                ->post("https://graph.facebook.com/v25.0/{$set->wa_phone_number_id}/messages", $data);

            Log::info('Meta API Response: ' . $response->body());

            if ($response->successful() && isset($response['messages'])) {
                return ['success' => true];
            }
            return ['success' => false, 'error' => 'Meta API Error: ' . ($response['error']['message'] ?? $response->body())];
        }

        if ($apiType === '3rd_party') {
            if (empty($set->wa_api_url)) {
                return ['success' => false, 'error' => '3rd Party API URL missing hai.'];
            }

            $payload = [
                'phone'   => $phone,
                'to'      => $phone,
                'number'  => $phone,
                'message' => $message,
                'body'    => $message,
            ];

            $headers = [];
            if (!empty($set->wa_api_key)) {
                $headers['Authorization'] = 'Bearer ' . $set->wa_api_key;
                $headers['apikey'] = $set->wa_api_key;
            }

            Log::info('3rd Party API Payload: ' . json_encode($payload));

            $response = Http::withoutVerifying()
                ->withHeaders($headers)
                ->post($set->wa_api_url, $payload);

            Log::info('3rd Party API Response: ' . $response->body());

            if ($response->successful()) {
                return ['success' => true];
            }
            return ['success' => false, 'error' => '3rd Party Error: ' . $response->body()];
        }

        return ['success' => false, 'error' => 'Unknown wa_api_type: ' . $apiType];
    }

    public function sendSMS($phone, $message, $set) 
    {
        $phone = preg_replace('/[^0-9+]/', '', $phone);
        if (!str_starts_with($phone, '+')) $phone = '+91' . ltrim($phone, '0');
        
        $url = "https://api.twilio.com/2010-04-01/Accounts/{$set->twilio_sid}/Messages.json";
        
        $response = Http::withoutVerifying()
            ->withBasicAuth($set->twilio_sid, $set->twilio_token)
            ->asForm()
            ->post($url, [
                'From' => $set->twilio_from,
                'To' => $phone,
                'Body' => $message
            ]);

        if ($response->successful() && isset($response['sid'])) {
            return ['success' => true];
        }
        return ['success' => false, 'error' => $response['message'] ?? 'SMS error'];
    }

    public function sendEmail($toEmail, $subject, $body, $set) 
    {
        try {
            config([
                'mail.mailers.smtp.host' => $set->smtp_host,
                'mail.mailers.smtp.port' => $set->smtp_port ?? 587,
                'mail.mailers.smtp.encryption' => ($set->smtp_encryption === 'none') ? null : $set->smtp_encryption,
                'mail.mailers.smtp.username' => $set->smtp_user,
                'mail.mailers.smtp.password' => $set->smtp_pass,
                'mail.from.address' => $set->smtp_from_email,
                'mail.from.name' => $set->smtp_from_name ?: 'Lead Scraper',
                'mail.mailers.smtp.stream' => [
                    'ssl' => [
                        'allow_self_signed' => true,
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                    ],
                ],
            ]);

            Mail::purge('smtp');

            $isHtml = ($body !== strip_tags($body));

            Mail::html($isHtml ? $body : nl2br(e($body)), function ($message) use ($toEmail, $subject) {
                $message->to($toEmail)
                        ->subject($subject ?: 'Message from us');
            });

            return ['success' => true];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}