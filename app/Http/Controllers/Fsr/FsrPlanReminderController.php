<?php

namespace App\Http\Controllers\Fsr;

use App\Http\Controllers\Controller;
use App\Models\WhatsAppTemplateSetting;
use App\Repositories\Fsr\FsrPlanReminderWhatsReporitoryInterface;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class FsrPlanReminderController extends Controller
{
    protected $FsrPlanReminderWhatsReporitory;

    public function __construct(FsrPlanReminderWhatsReporitoryInterface $FsrPlanReminderWhatsReporitory)
    {
        $this->FsrPlanReminderWhatsReporitory = $FsrPlanReminderWhatsReporitory;
    }

   
    /**
     * Send FSR Plan Reminder WhatsApp Template API
     */
    public function PlanReminder(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'            => 'required|string|max:100',
                'mobile'          => 'required|string|max:15',
                'plan'            => 'required|string|max:100',
                'plan_start_date' => 'nullable|date',
                'plan_end_date'   => 'nullable|date',
            ], [
                'name.required'   => 'Name is required.',
                'mobile.required' => 'Mobile number is required.',
                'plan.required'   => 'Plan is required.',
            ]);

            $startInput = $validated['plan_start_date'] ?? null;
            $endInput   = $validated['plan_end_date'] ?? null;

            if (empty($startInput) && empty($endInput)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors'  => [
                        'plan_end_date' => ['Please provide either plan_start_date or plan_end_date.'],
                    ],
                ], 422);
            }

            // Date logic:
            // If plan_end_date is provided, keep it as-is.
            // If only plan_start_date is provided, plan_end_date = plan_start_date + 365 days.
            $startDate = $startInput ? Carbon::parse($startInput) : null;
            $endDate   = $endInput   ? Carbon::parse($endInput)   : $startDate->copy()->addDays(365);

            $mobile = preg_replace('/\D/', '', $validated['mobile']);
            if (strlen($mobile) == 10 && !str_starts_with($mobile, '91')) {
                $mobile = '91' . $mobile;
            }

            if (strlen($mobile) < 10) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors'  => [
                        'mobile' => ['Please provide a valid mobile number.'],
                    ],
                ], 422);
            }

            $templateName = 'fsrscore_plan';
            $languageCode = 'en';
            $validUntil   = $endDate->format('d M Y');

            // Positional parameters matching fsrscore_plan body:
            // {{1}} => name, {{2}} => plan, {{3}} => valid until date
            $parameters = [
                (string) $validated['name'],
                (string) $validated['plan'],
                (string) $validUntil,
            ];

            $templateSetting = WhatsAppTemplateSetting::where('status', 'active')
                ->where(function ($query) use ($templateName) {
                    $query->where('template_code', $templateName)
                        ->orWhere('template_name', $templateName);
                })
                ->first();

            if ($templateSetting && !empty($templateSetting->template_code)) {
                $response = $this->FsrPlanReminderWhatsReporitory->sendWhatsAppMessage(
                    $mobile,
                    $templateSetting->template_code,
                    $parameters,
                    []
                );
            } else {
                $payload = [
                    'messaging_product' => 'whatsapp',
                    'to'                => $mobile,
                    'type'              => 'template',
                    'template'          => [
                        'name'       => $templateName,
                        'language'   => [
                            'code' => $languageCode,
                        ],
                        'components' => [
                            [
                                'type'       => 'body',
                                'parameters' => array_map(fn ($value) => [
                                    'type' => 'text',
                                    'text' => $value,
                                ], $parameters),
                            ],
                        ],
                    ],
                ];

                $response = $this->FsrPlanReminderWhatsReporitory->sendWhatsApp($payload);
            }

            $responseData = is_string($response) ? json_decode($response) : null;

            $status = 'failed';
            if (isset($responseData->messages[0]->message_status)) {
                $status = $responseData->messages[0]->message_status == 'accepted'
                    ? 'sent'
                    : $responseData->messages[0]->message_status;
            }

            return response()->json([
                'success' => true,
                'message' => 'Plan reminder sent successfully to your WhatsApp.',
                'status'  => $status,
                'data'    => [
                    'name'            => $validated['name'],
                    'mobile'          => $mobile,
                    'plan'            => $validated['plan'],
                    'plan_start_date' => $startDate ? $startDate->format('Y-m-d') : null,
                    'plan_end_date'   => $endDate->format('Y-m-d'),
                    'valid_until'     => $validUntil,
                    'template_name'   => $templateName,
                    'language'        => $languageCode,
                ],
            ]);
        } catch (ValidationException $e) {
            Log::warning('Plan reminder validation failed.', [
                'errors' => $e->errors(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error while sending plan reminder.', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again later.',
            ], 500);
        }
    }
}
