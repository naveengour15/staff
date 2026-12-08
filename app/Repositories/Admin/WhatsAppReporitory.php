<?php

namespace App\Repositories\Admin;

use App\Models\Employee;
use App\Models\NotificationHistory;

use App\Models\fsr\FsrNotificationHistory;
use App\Models\WhatsAppTemplateSetting;
use App\Models\TenantWhatsappSetting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Repositories\Admin\WhatsAppReporitoryInterface;

class WhatsAppReporitory implements WhatsAppReporitoryInterface
{
    public function sendWhatsApp(array $data, $tenantId = null)
    {
        try {

            $ch = curl_init();

            // Tenant
            $tenantId = getTenantId();

            $whatsapp = getCommunicationConfigs('whatsapp');
           
            if (empty($whatsapp) || $whatsapp->is_active==0) {
               Log::error('WhatsApp send failed: WhatsApp template setting is not configured');
                return false;
            }

            $whatsapp_api_url = $whatsapp->config['whatsapp_api_url'];
            $whatsapp_api_token = $whatsapp->config['token'];

            // Validate URL
            if (empty($whatsapp_api_url)) {
                Log::error('WhatsApp CURL execution failed', [
                    'error' => 'API URL is empty or not configured',
                ]);
                curl_close($ch);
                return false;
            }

            //$whatsapp_api_url = env('WHATSAPP_API_URL');
            //$whatsapp_api_token = env('WHATSAPP_TOKEN');

            curl_setopt($ch, CURLOPT_URL, $whatsapp_api_url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

    
            $token = $whatsapp_api_token;

            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Authorization: Bearer " . $token,
                "Content-Type: application/json"
            ]);
    
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    
            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                $error_msg = curl_error($ch);
                Log::error('WhatsApp CURL execution failed', [
                    'error' => $error_msg,
                    'url' => $whatsapp_api_url,
                ]);
                curl_close($ch);
                return false;
            }

            curl_close($ch);

            $responseData = json_decode($response);
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('WhatsApp CURL execution failed', [
                    'error' => 'Invalid JSON response',
                    'raw_response' => substr($response, 0, 500),
                ]);
                return false;
            }

            $status = 'failed';
            if (isset($responseData->messages[0]->message_status)) {
                $status = $responseData->messages[0]->message_status == 'accepted' ? 'sent' : $responseData->messages[0]->message_status;
            } elseif (isset($responseData->error)) {
                $status = 'failed';
            }

            $mobileNumber = $data['to'] ?? '';
            $templateName = $data['template']['name'] ?? 'whatsapp';
            
            // Try to find employee by phone
            $employee = Employee::where('phone', $mobileNumber)->where('tenant_id', $tenantId)->first();

            NotificationHistory::create([
                'tenant_id' => $tenantId,
                'employee_id' => $employee ? $employee->id : null,
                'notification_type' => $templateName,
                'type' => 'Whatsapp',
                'send_to' => $mobileNumber,
                'title' => $templateName,
                'status' => $status,
            ]);

            return $response;       

        } catch (\Throwable $th) {
            Log::error('WhatsApp Send Failed', [
                'error' => $th->getMessage(),
                'line' => $th->getLine(),
                'file' => $th->getFile(),
            ]);
        }   
    }

    public function sendWhatsAppMessage(
        string $mobileNumber,
        string $templateCode,
        array $bodyParameters = [],
        array $buttonParameters = [],
        $tenant = null
    ) {
        $templateName = '';

        try {   
            
            if ($tenant === null ){
                $tenantId = getTenantId();
                
            } if ($tenant && !empty($tenant->id)) {
                $tenantId = $tenant->id;
            }
           
            // Guard: ensure we have a tenant instance before accessing its id
            if (is_null($tenantId) || !isset($tenantId)) {
                Log::error('WhatsApp send failed: tenant not resolved', [
                    'mobile' => $mobileNumber,
                    'templateCode' => $templateCode,
                ]);
                return false;
            }

             $template = WhatsAppTemplateSetting::where('template_code', $templateCode)
                ->where('status','active')
                ->first();

            if (empty($template)) {
                Log::error('WhatsApp send failed: whatsapp template not enabled', [
                    'mobile' => $mobileNumber,
                    'templateCode' => $templateCode,
                ]);
                return false;
            }

            $isTemplateSettingActive = TenantWhatsappSetting::where('tenant_id', $tenantId)
                ->where('template_id', $template->id)
                ->where('status', 'active')
                ->exists();

            if (!$isTemplateSettingActive) {
                Log::error('WhatsApp send failed: Template is inactive or not enabled for tenant', [
                    'tenant_id' => $tenantId,
                    'template_id' => $template->id,
                    'template_code' => $templateCode,
                ]);

                return false;
            }

            
            $templateName = '';
            if ($template && $template->status == 'active') {
                $languageCode = $template->language_code;
                $templateName = $template->template_name;
            } else{
                Log::error('WhatsApp Template Not Active', [
                    'template' => $templateName,
                ]);
                return false;
            }
            // Remove non numeric characters
            $mobileNumber = preg_replace('/\D/', '', $mobileNumber);

            // Add India country code
            if (!str_starts_with($mobileNumber, '91')) {
                $mobileNumber = '91' . $mobileNumber;
            }

            $templateBodyParameters = [];

            foreach ($bodyParameters as $param) {

                // Named parameter
                if (is_array($param)) {

                    $templateBodyParameters[] = [
                        "type" => "text",
                        "parameter_name" => $param['name'],
                        "text" => (string) $param['value']
                    ];

                } else {

                    // Normal numeric parameter
                    $templateBodyParameters[] = [
                        "type" => "text",
                        "text" => (string) $param
                    ];
                }
            }

            $components = [];

            if (!empty($templateBodyParameters)) {

                $components[] = [
                    "type" => "body",
                    "parameters" => $templateBodyParameters
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | Button Parameters
            |--------------------------------------------------------------------------
            */

            if (!empty($buttonParameters)) {

                foreach ($buttonParameters as $button) {

                    $components[] = [
                        "type" => "button",
                        "sub_type" => "url",
                        "index" => (string) ($button['index'] ?? 0),
                        "parameters" => [
                            [
                                "type" => "text",
                                "text" => (string) ($button['value'] ?? '')
                            ]
                        ]
                    ];
                }
            }

            $data = [
                "messaging_product" => "whatsapp",
                "to" => $mobileNumber,
                "type" => "template",
                "template" => [
                    "name" => $templateName,
                    "language" => [
                        "code" => $languageCode
                    ],
                    "components" => $components
                ]
            ];

            // Log::info('WhatsApp Template Payload', [
            //     'template' => $templateName,
            //     'payload' => $data
            // ]);

            return $this->sendWhatsApp($data);

        } catch (\Throwable $e) {

            Log::error('WhatsApp Template Failed', [
                'mobile' => $mobileNumber,
                'template' => $templateName,
                'body_parameters' => $bodyParameters,
                'button_parameters' => $buttonParameters,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return false;
        }
    }



    public function sendWhatsAppMessageFSR($customer)
    {
         try {

            $languageCode = 'en';
            $templateName = '';
           // $customer->emi_date = '2026-07-03';
            $emiDate = Carbon::parse($customer->emi_date);


            // Decide template
            $templateName = match (true) {
                $emiDate->isSameDay(now()->addDays(3)) => 'fsrscore_before_due_date_new',
                $emiDate->isToday() => 'fsrscore_due_today_reminder',
                $emiDate->isSameDay(now()->subDays(4)) => 'fsrscore_emi_overdue_5_days',
                default => null,
            };

            // Trim any accidental whitespace
            $templateName = $templateName ? trim($templateName) : null;

            // No message required
            if (!$templateName) {
                 Log::error('WhatsApp Template not found', [
                    'customer_name' => $customer->customer_name ?? '',
                    'mobile' => $customer->mobile ?? '',
                    'emi_date' => $customer->emi_date ?? '',
                ]);
                return false;
            }

             // Initialize reminder flag
            $reminder = 0;
            // Set reminder based on template name (trimmed)
            if ($templateName === 'fsrscore_due_today_reminder') {
                $reminder = 2;

                if($customer->reminder_2 == 1){
                    return array('status' => 'already_sent', 'reminder' => $reminder, 'message' => 'Message Already Sent');
                }
            } elseif ($templateName === 'fsrscore_before_due_date_new') {
                $reminder = 1;
                if($customer->reminder_1 == 1){
                    return array('status' => 'already_sent', 'reminder' => $reminder, 'message' => 'Message Already Sent');
                }
            } elseif ($templateName === 'fsrscore_emi_overdue_5_days') {
                $reminder = 3;
                if($customer->reminder_3 == 1){
                    return array('status' => 'already_sent', 'reminder' => $reminder, 'message' => 'Message Already Sent');
                }
            }
            
            $alreadySent = FsrNotificationHistory::where('reference_id', $customer->id)
                ->where('notification_type', $templateName)
                ->where('status', 'sent')->exists();

            if ($alreadySent) {
                return array('status' => 'sent', 'reminder' => $reminder);
            }
               
            
            // Use customer's mobile number, ensure country code (India)
            $mobileNumber = preg_replace('/\D/', '', $customer->mobile ?? '');
            if (!str_starts_with($mobileNumber, '91')) {
                $mobileNumber = '91' . $mobileNumber;
            }

            $customerName = str_replace(' ', '-', $customer->customer_name);
            $parameters = [
                [
                    'type' => 'text',
                    'text' => $customerName
                ],
                [
                    'type' => 'text',
                    'text' => 'Mobile'
                ],
                [
                    'type' => 'text',
                    'text' => $customer->emi_amount
                ],                
                [
                    'type' => 'text',
                    'text' => $customer->emi_date
                ]
            ];
         
            $components = [
                [
                    'type' => 'body',
                    'parameters' => $parameters
                ],
            ];

            $payload = [
                'messaging_product' => 'whatsapp',
                'to' => $mobileNumber,
                'type' => 'template',
                'template' => [
                    'name' => $templateName,
                    'language' => [
                        'code' => $languageCode,
                    ],
                    'components' => $components,
                ],
            ];

            // Validate API credentials from communication config
            $whatsapp = getCommunicationConfigs('whatsapp');
            
            if (empty($whatsapp) || $whatsapp->is_active == 0) {
                Log::error('EMI WhatsApp Message send Error', [
                    'message' => 'WhatsApp configuration is not active',
                    'customer_name' => $customer->customer_name ?? '',
                    'customer_mobile' => $customer->mobile ?? '',
                ]);
                return false;
            }

            $whatsapp_api_url = $whatsapp->config['whatsapp_api_url'] ?? null;
            $whatsapp_token = $whatsapp->config['token'] ?? null;

            if (empty($whatsapp_api_url) || empty($whatsapp_token)) {
                Log::error('EMI WhatsApp Message send Error', [
                    'message' => 'WhatsApp API URL or Token is not configured',
                    'customer_name' => $customer->customer_name ?? '',
                    'customer_mobile' => $customer->mobile ?? '',
                ]);
                return false;
            }

            $ch = curl_init();

            curl_setopt_array($ch, [
                CURLOPT_URL => $whatsapp_api_url,
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => true, // Required
                CURLOPT_POSTFIELDS => json_encode($payload),
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $whatsapp_token,
                    'Content-Type: application/json',
                ],
                CURLOPT_TIMEOUT => 30,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => 0,
            ]);

            $response = curl_exec($ch);

            if ($response === false) {
                Log::error('WhatsApp CURL execution failed', [
                    'error' => curl_error($ch),
                ]);
                curl_close($ch);
                return false;
            }

            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            curl_close($ch);

            $responseData = json_decode($response);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('EMI WhatsApp Message send Error', [
                    'message' => 'invalid response',
                    'customer_name' => $customer->customer_name ?? '',
                    'customer_mobile' => $customer->mobile ?? '',
                    'json_error' => json_last_error_msg(),
                    'raw_response' => substr($response, 0, 500),
                ]);
                return false;
            }

            // Log::info('WhatsApp Response', [
            //     'http_code' => $httpCode,
            //     'response' => $responseData,
            // ]);

            $status = 'failed';

            if (
                $httpCode == 200 &&
                isset($responseData->messages[0]->message_status)
            ) {
                $status = $responseData->messages[0]->message_status == 'accepted'
                    ? 'sent'
                    : $responseData->messages[0]->message_status;
            } else {
                Log::error('WhatsApp Template Send Failed', [
                    'http_code' => $httpCode,
                    'response'  => $responseData,
                ]);
            }

            FsrNotificationHistory::create([
                'reference_id' => $customer->id ?? null,
                'employee_id' => $customer->customer_id,
                'notification_type' => $templateName,
                'type' => 'Whatsapp',
                'send_to' => $customer->mobile ?? '',
                'title' => $templateName,
                'status' => $status,
            ]);

            return array('status' => $status, 'reminder' => $reminder);

        } catch (\Throwable $th) {
            Log::error('WhatsApp Send Failed', [
                'error' => $th->getMessage(),
                'line' => $th->getLine(),
                'file' => $th->getFile(),
            ]);

            return false;
        }
    }
    // public function sendWhatsAppMessage(
    //     string $mobileNumber,
    //     string $templateName,
    //     string $languageCode = 'en',
    //     array $bodyParameters = [],
    //     array $buttonParameters = []
    // ) {
    //     try {

    //         // Remove non numeric characters
    //         $mobileNumber = preg_replace('/\D/', '', $mobileNumber);

    //         // Add India country code
    //         if (!str_starts_with($mobileNumber, '91')) {
    //             $mobileNumber = '91' . $mobileNumber;
    //         }

    //         /*
    //         |--------------------------------------------------------------------------
    //         | Body Parameters
    //         |--------------------------------------------------------------------------
    //         */
    //         $templateBodyParameters = [];

    //         foreach ($bodyParameters as $param) {
    //             $templateBodyParameters[] = [
    //                 "type" => "text",
    //                 "text" => (string) $param
    //             ];
    //         }

    //         /*
    //         |--------------------------------------------------------------------------
    //         | Components
    //         |--------------------------------------------------------------------------
    //         */
    //         $components = [];

    //         // Add body component
    //         if (!empty($templateBodyParameters)) {
    //             $components[] = [
    //                 "type" => "body",
    //                 "parameters" => $templateBodyParameters
    //             ];
    //         }

    //         /*
    //         |--------------------------------------------------------------------------
    //         | Button Parameters
    //         |--------------------------------------------------------------------------
    //         | Example:
    //         | [
    //         |     [
    //         |         'index' => 0,
    //         |         'value' => '12345'
    //         |     ]
    //         | ]
    //         |--------------------------------------------------------------------------
    //         */
    //         if (!empty($buttonParameters)) {

    //             foreach ($buttonParameters as $button) {

    //                 $components[] = [
    //                     "type" => "button",
    //                     "sub_type" => "url",
    //                     "index" => (string) ($button['index'] ?? 0),
    //                     "parameters" => [
    //                         [
    //                             "type" => "text",
    //                             "text" => (string) ($button['value'] ?? '')
    //                         ]
    //                     ]
    //                 ];
    //             }
    //         }

    //         $data = [
    //             "messaging_product" => "whatsapp",
    //             "to" => $mobileNumber,
    //             "type" => "template",
    //             "template" => [
    //                 "name" => $templateName,
    //                 "language" => [
    //                     "code" => $languageCode
    //                 ],
    //                 "components" => $components
    //             ]
    //         ];

    //         Log::info('WhatsApp Template Payload', [
    //             'template' => $templateName,
    //             'payload' => $data
    //         ]);

    //         return $this->sendWhatsApp($data);

    //     } catch (\Throwable $e) {

    //         Log::error('WhatsApp Template Failed', [
    //             'mobile' => $mobileNumber,
    //             'template' => $templateName,
    //             'body_parameters' => $bodyParameters,
    //             'button_parameters' => $buttonParameters,
    //             'error' => $e->getMessage(),
    //             'line' => $e->getLine(),
    //             'file' => $e->getFile(),
    //         ]);

    //         return false;
    //     }
    // }

    public function sendWhatsAppHelloWorld(string $mobileNumber, string $message="Hello Testing")
    {   
        $data = [
            "messaging_product" => "whatsapp",
            "to" => $mobileNumber,
            "type" => "template",
            "template" => [
                "name" => "hello_world",
                "language" => [
                    "code" => "en_US"
                ]
            ]
        ];
        return $this->sendWhatsApp($data);
    }

    public function sendWhatsAppOTP(string $mobileNumber, string $otp, string $from = 'Chalo Online')
    {
        $mobileNumber = preg_replace('/\D/', '', $mobileNumber);

        if (!str_starts_with($mobileNumber, '91')) {
            $mobileNumber = '91' . $mobileNumber;
        }
        $data = [
            "messaging_product" => "whatsapp",
            "to" => $mobileNumber,
            "type" => "template",
            "template" => [
                "name" => "otp",
                "language" => [
                    "code" => "en_US"
                ],
                "components" => [
                    [
                        "type" => "body",
                        "parameters" => [
                            [
                                "type" => "text",
                                "text" => $otp
                            ],
                            [
                                "type" => "text",
                                "text" => $from
                            ]
                        ]
                    ],
                    [
                        "type" => "button",
                        "sub_type" => "url",
                        "index" => "0",
                        "parameters" => [
                            [
                                "type" => "text",
                                "text" => "verify" // Must be <= 15 chars. This appends to your base URL in the template.
                            ]
                        ]
                    ]
                ]
            ]
        ];
        return $this->sendWhatsApp($data);
    }

    public function staffOnboarding(string $mobileNumber, string $customerName)
    {
        try {

            $templateName = 'staff_onboarding_new';

            // Remove non numeric characters
            $mobileNumber = preg_replace('/\D/', '', $mobileNumber);

            // Add India country code
            if (!str_starts_with($mobileNumber, '91')) {
                $mobileNumber = '91' . $mobileNumber;
            }

            $data = [
                "messaging_product" => "whatsapp",
                "to" => $mobileNumber,
                "type" => "template",
                "template" => [
                    "name" => $templateName,
                    "language" => [
                        "code" => "en"
                    ],
                    "components" => [
                        [
                            "type" => "body",
                            "parameters" => [
                                [
                                    "type" => "text",
                                    "text" => $customerName
                                ]
                            ]
                        ]
                    ]
                ]
            ];

            // Log::info('WhatsApp Staff Onboarding Payload', [
            //     'payload' => $data
            // ]);

            return $this->sendWhatsApp($data);

        } catch (\Throwable $e) {

            Log::error('Staff onboarding WhatsApp failed', [
                'mobile' => $mobileNumber,
                'customer_name' => $customerName,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
            ]);

            return false;
        }
    }
       
    public function staffCredentialApproved(string $mobileNumber, string $customerName)
    {
        try {

            // Remove all non-numeric characters
            $mobileNumber = preg_replace('/\D/', '', $mobileNumber);

            // Add India country code if not exists
            if (!str_starts_with($mobileNumber, '91')) {
                $mobileNumber = '91' . $mobileNumber;
            }

            // Last 10 digit mobile number
            $mobile_number = substr($mobileNumber, -10);

            $templateName = 'staff_login';

            $data = [
                "messaging_product" => "whatsapp",
                "to" => $mobileNumber,
                "type" => "template",
                "template" => [
                    "name" => $templateName,
                    "language" => [
                        "code" => "en_US"
                    ],
                    "components" => [
                        [
                            "type" => "body",
                            "parameters" => [
                                [
                                    "type" => "text",
                                    "text" => $customerName
                                ],
                                [
                                    "type" => "text",
                                    "text" => $mobile_number
                                ]
                            ]
                        ]
                    ]
                ]
            ];

            // Log::info('WhatsApp Staff Credential Payload', [
            //     'mobile' => $mobileNumber,
            //     'payload' => $data
            // ]);

            $response = $this->sendWhatsApp($data);

            // Log::info('WhatsApp Staff Credential Response', [
            //     'mobile' => $mobileNumber,
            //     'response' => $response
            // ]);

            return $response;

        } catch (\Throwable $e) {

            Log::error('Failed to send staff credential WhatsApp message', [
                'mobile' => $mobileNumber,
                'customer_name' => $customerName,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return false;
        }
    }

    public function payrollPaymentAlert(string $mobileNumber, string $customerName, string $salary)
    {
        try {
            $templateName = 'payroll_payment_update';
            $mobileNumber = preg_replace('/\D/', '', $mobileNumber);

            if (!str_starts_with($mobileNumber, '91')) {
                $mobileNumber = '91' . $mobileNumber;
            }

            $data = [
                "messaging_product" => "whatsapp",
                "to" => $mobileNumber,
                "type" => "template",
                "template" => [
                    "name" => $templateName,
                    "language" => [
                        "code" => "en"
                    ],
                    "components" => [
                        [
                            "type" => "body",
                            "parameters" => [
                                [
                                    "type" => "text",
                                    "text" => $customerName
                                ],
                                [
                                    "type" => "text",
                                    "text" => $salary
                                ]
                            ]
                        ]
                    ]
                ]
            ];

            $response = $this->sendWhatsApp($data);

            // Log::info('WhatsApp Staff Payment Update', [
            //     'mobile' => $mobileNumber,
            //     'response' => $response
            // ]);

            return $response;

        } catch (\Throwable $e) {

            Log::error('Failed to send staff Payment Update WhatsApp message', [
                'mobile' => $mobileNumber,
                'customer_name' => $customerName,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return false;
        }
    }
    
    public function payrollPartialPaymentAlert(string $mobileNumber, string $employeeName, string $partialAmount, string $remainingAmount)
    {
        $templateName = 'partial_payroll_payment_update';
        $mobileNumber = preg_replace('/\D/', '', $mobileNumber);

        if (!str_starts_with($mobileNumber, '91')) {
            $mobileNumber = '91' . $mobileNumber;
        }
        $data = [
            "messaging_product" => "whatsapp",
            "to" => $mobileNumber,
            "type" => "template",
            "template" => [
                "name" => $templateName,
                "language" => [
                    "code" => "en"
                ],
                "components" => [
                    [
                        "type" => "body",
                        "parameters" => [
                            [
                                "type" => "text",
                                "text" => $employeeName
                            ],
                            [
                                "type" => "text",
                                "text" => $partialAmount
                            ],
                            [
                                "type" => "text",
                                "text" => $remainingAmount
                            ]
                        ]
                    ]
                ]
            ]
        ];
    
        return $this->sendWhatsApp($data);
    }  


    
    /******************************* END OF CLASS ********************************/ 
}