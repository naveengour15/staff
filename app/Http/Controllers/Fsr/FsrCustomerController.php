<?php

namespace App\Http\Controllers\Fsr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

use Carbon\Carbon;
use Illuminate\Support\Str;

use App\Models\fsr\FsrCustomer;
use App\Models\fsr\FsrCustomerEmiPending;
use App\Models\fsr\FsrMobileVerification;
use App\Models\fsr\FsrCustomerGuarantor;

use App\Helpers\BuildSmsHelper;

use App\Repositories\Fsr\FsrCustomerRepositoryInterface;
use App\Repositories\Fsr\FsrActionTrailRepositoryInterface;
use App\Repositories\Fsr\FsrWhatsAppReporitoryInterface;

class FsrCustomerController extends Controller
{
    protected $customerRepository;
    protected $actionTrailRepository;
    protected $whatsAppReporitory;

    public function __construct(
        FsrCustomerRepositoryInterface $customerRepository,
        FsrActionTrailRepositoryInterface $actionTrailRepository,
        FsrWhatsAppReporitoryInterface $whatsAppReporitory
    ) {

        $this->customerRepository = $customerRepository;
        $this->actionTrailRepository = $actionTrailRepository;
        $this->whatsAppReporitory = $whatsAppReporitory;
    }



    public function store(Request $request)
    {
        try {
            // Log::info('Customer store API called.', [
            //     'ip' => $request->ip(),
            // ]);

            $response = $this->customerRepository->store($request);

            return response()->json([
                'success' => $response['success'],
                'message' => $response['message'],
                'data'    => $response['data'] ?? null,
                'errors'  => $response['errors'] ?? null,
            ], $response['status']);

        } catch (\Exception $e) {
            Log::error('Customer store API error.', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again later.',
                'data'    => null,
                'errors'  => [
                    'exception' => $e->getMessage(), // Remove this in production if you don't want to expose errors
                ],
            ], 500);
        }
    }

    
    public function sendOtp(Request $request)
    {
        try {
            $request->validate([
                'mobile' => 'required|string',
                'whatsapp' => 'nullable',
            ]);
            
            $mobile = $request->mobile;
            if (str_starts_with($mobile, '91') && strlen($mobile) == 12) {
                $mobile = substr($mobile, 2);
            }

            // Generate OTP
            $otp = (string) random_int(100000, 999999);

            FsrMobileVerification::create([
                'mobile_number' => $mobile,
                'otp'           => $otp,
                'token'         => (string) Str::uuid(),
            ]);
            $message = 'OTP sent successfully to your WhatsApp.';
            $status = 'pending';
            
            $sendWhatsapp = filter_var($request->whatsapp, FILTER_VALIDATE_BOOLEAN);

            if($sendWhatsapp) {
                if (strlen($mobile) == 10 && !str_starts_with($mobile, '91')) {
                    $mobile = '91' . $mobile;
                }

                $parameters = [
                    [
                        'name'  => 'otp',
                        'value' => $otp,
                    ],
                    [
                        'name'  => 'company_name',
                        'value' => 'Chalo Online',
                    ],
                ];

                $buttonParameters = [
                    [
                        'index' => 0,
                        'value' => 'verify',
                    ],
                ];
                

                $response = $this->whatsAppReporitory->sendWhatsAppMessage(
                    $mobile,
                    'CHALO_OTP',
                    $parameters,
                    $buttonParameters
                );


                $responseData = json_decode($response);

                $status = 'failed';
                if (isset($responseData->messages[0]->message_status)) {
                    $status = $responseData->messages[0]->message_status == 'accepted'
                        ? 'sent'
                        : $responseData->messages[0]->message_status;
                }
            } else {
          
                $smsResponse = BuildSmsHelper::sendOtp('staff onboarding verify otp', null, $request->mobile, $otp, 'Chalo Online');
                $status = 'success';
                $message = 'OTP sent successfully to your mobile no.';
                if (!$smsResponse || (is_array($smsResponse) && empty($smsResponse['status']))) {
                    Log::error('OTP sent failed to your mobile number', ['mobile' => $request->mobile]);
                   $status = 'failed';
                   $message = 'OTP sent failed to your mobile number';
                }
            }

            session()->forget([
                'customer_otp',
                'customer_otp_mobile',
                'customer_otp_sent_at',
            ]);

            session([
                'customer_otp'          => $otp,
                'customer_otp_mobile'   => $mobile,
                'customer_otp_sent_at'  => time(),
                'customer_otp_verified' => false,
            ]);

            return response()->json([
                'success' => true,
                'message' => $message,
                'status'  => $status,
            ]);
        } catch (ValidationException $e) {

            Log::warning('OTP validation failed.', [
                'errors' => $e->errors(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $e->errors(),
            ], 422);

        } catch (\Exception $e) {

            Log::error('Error while sending OTP.', [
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


    public function verifyOtp(Request $request)
    {
        try {
            $request->validate([
                'mobile' => 'required|string',
                'otp'    => 'required|digits:6',
            ]);

            $otpRecord = FsrMobileVerification::where('mobile_number', $request->mobile)
                ->where('otp', $request->otp)
                ->latest()
                ->first();

            if (!$otpRecord) {
                Log::warning('Invalid OTP entered.', [
                    'mobile' => $request->mobile,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Invalid OTP.',
                ], 422);
            }

            // OTP Expiry (5 minutes)
            if ($otpRecord->created_at->diffInMinutes(now()) > 5) {

                // Log::warning('OTP expired.', [
                //     'mobile' => $request->mobile,
                // ]);

                return response()->json([
                    'success' => false,
                    'message' => 'OTP has expired. Please request a new OTP.',
                ], 422);
            }

            // Delete OTP after successful verification
            $otpRecord->delete();

            
            $token = Str::random(40);
            

            session()->forget([
                'customer_otp',
                'customer_otp_sent_at',
                'token'
            ]);

            session([
                'customer_otp_verified'        => true,
                'customer_otp_verified_mobile' => $request->mobile,
                'token'                        => $token,
            ]);

            return response()->json([
                'success'       => true,
                'message'       => 'OTP verified successfully.',
                'token'         => $token,
            ]);

        } catch (ValidationException $e) {

            Log::warning('OTP verification validation failed.', [
                'errors' => $e->errors(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $e->errors(),
            ], 422);

        } catch (\Exception $e) {

            Log::error('Error while verifying OTP.', [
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

    public function storeGuarantor(Request $request)
    {
        try {
            $request->validate([
                'customer_id'       => 'required|string',
                'guarantor_name'    => 'required|string',
                'guarantor_mobile'  => 'required|string',
            ]);

            $user = FsrCustomer::where('customer_id', $request->customer_id)->first();

            if (!$user) {
                Log::warning('Invalid customer id.', [
                    'customer_id' => $request->customer_id,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Invalid customer_id.',
                ], 422);
            }

            $emi = FsrCustomerEmiPending::where('customer_id', $user->customer_id)
                ->latest()
                ->first();

            $guarantor = FsrCustomerGuarantor::create([
                'refrensh_id'    => $emi ? $emi->id : null,
                'customer_id'    => $user->customer_id,
                'guarantor_mobile'  => $request->guarantor_mobile,
                'guarantor_name' => $request->guarantor_name,
                'status'         => 'active',
            ]);

            Log::info('Guarantor created successfully.', [
                'guarantor_id' => $guarantor->id,
                'guarantor_name' => $guarantor->guarantor_name,
                'customer_id'  => $user->customer_id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Guarantor created successfully.',
                'guarantor_id' => $guarantor->id,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validation failed while storing guarantor.', [
                'errors' => $e->errors(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error while storing guarantor.', [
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
    /************************** END OF CLASS **************************/ 
}