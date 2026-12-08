<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\fsr\FsrCustomerEmiPending;
use App\Models\fsr\FsrDayMessageReportCount;

use Illuminate\Support\Facades\Log;

use App\Repositories\Fsr\FsrWhatsAppReporitoryInterface;
use App\Repositories\Fsr\FsrActionTrailRepositoryInterface;

class SendPendingWhatsappMessages extends Command
{
    protected $signature = 'emi-send:send-fsr-emi-pending-whatsapp-messages';

    protected $description = 'Send pending WhatsApp messages';

    protected FsrWhatsAppReporitoryInterface $whatsAppReporitory;
    protected FsrActionTrailRepositoryInterface $actionTrailRepository;

    public function __construct(FsrWhatsAppReporitoryInterface $whatsAppReporitory, FsrActionTrailRepositoryInterface $actionTrailRepository)
    {
        parent::__construct();
        $this->whatsAppReporitory = $whatsAppReporitory;
        $this->actionTrailRepository = $actionTrailRepository;
    }

    public function handle()
    {
        try {
          //  Log::info('WhatsApp Cron Started');
            $currentDate = now()->format('Y-m-d');
            $before5DaysDate = now()->subDays(4)->format('Y-m-d');
            $after3DaysDate = now()->addDays(3)->format('Y-m-d');

            $customers = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                ->where('emi_date', $currentDate)
                ->where('reminder_2', 0)               
                ->where('emi_amount', '>', 0)
                ->limit(25)
                ->get();

            // After 3 days
            $customers1 = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                ->where('emi_date', $after3DaysDate)
                ->where('reminder_1', 0)
                ->where('emi_amount', '>', 0)
                ->limit(10)
                ->get();

            // Before 4 days
            $customers2 = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                ->where('emi_date', $before5DaysDate)
                ->where('reminder_3', 0)
                ->where('emi_amount', '>', 0)
                ->limit(10)
                ->get();

            $customers = $customers->merge($customers1)->merge($customers2);
           
                // EMI Date = 3 days ago -> Reminder 2                   
                // EMI Date = 4 days ago -> Reminder 3
                    
          

            if ($customers->isEmpty()) {
               // Log::info('No pending WhatsApp messages found');
                return;
            }
            $currentMessageReport = FsrDayMessageReportCount::where('date', $currentDate)->first();

            if(!$currentMessageReport) {
                $currentMessageReport = FsrDayMessageReportCount::updateOrCreate([
                    'date' => $currentDate,
                    ], [
                    'total_message' => 0,
                    'before_message' => 0,
                    'today_message' => 0,
                    'after_message' => 0,
                    'sent_message' => 0,
                    'failed_message' => 0,
                    'status' => 'active',
                    'created_by' => 1,
                    'updated_by' => 1, 
                ]);
            }
           
            foreach ($customers as $customer) {
                $customerOld = $customer->getOriginal();
                $whatsResponse = $this->whatsAppReporitory->sendWhatsAppMessageFSR($customer);
                  
                if (is_array($whatsResponse) && $whatsResponse['status'] === 'sent') {
                    switch ($whatsResponse['reminder'] ?? null) {
                        case 1:
                            $customer->update(['reminder_1' => 1]);
                            break;
                        case 2:
                            $customer->update(['reminder_2' => 1]);
                            break;
                        case 3:
                            $customer->update(['reminder_3' => 1]);
                            break;
                    }

                    $currentMessageReport->increment('sent_message');
                    $currentMessageReport->save();

                } elseif(is_array($whatsResponse) && $whatsResponse['status'] === 'already_sent'){
                    
                    // Log::info('EMI WhatsApp Message Already Sent', [
                    //     'message' => $whatsResponse['message'],
                    //     'customer_name' => $customer->customer_name ?? '',
                    //     'customer_mobile' => $customer->mobile ?? '',
                    // ]);
                } else {
                    $currentMessageReport->increment('failed_message');
                    $currentMessageReport->save();
                    $responseStatus = is_array($whatsResponse) ? ($whatsResponse['status'] ?? 'unknown') : 'invalid response';
                    
                    Log::error('EMI WhatsApp Message send Error', [
                        'message' => $responseStatus,
                        'customer_name' => $customer->customer_name ?? '',
                        'customer_mobile' => $customer->mobile ?? '',
                    ]);
                }   
                $this->actionTrailRepository->storeActionTrail([
                    'table_name'   => 'fsr_customer_emi_pendings',
                    'reference_id' => $customer->id,
                    'action'       => 'update',    
                    'updated_by'   => 1,
                    'updated_by_role_id' => 1,
                    'old_details'  => $customerOld,                    
                    'details'      => $customer->toArray(),
                    'status'       => $whatsResponse['status']
                ]);

                sleep(1);            
            }
        } catch (\Exception $e) {

            Log::error('WhatsApp Cron Error', [
                'id' => $customer->id,
                'error' => $e->getMessage()
            ]);
        }

        //Log::info('WhatsApp Cron Completed');
    }
}
