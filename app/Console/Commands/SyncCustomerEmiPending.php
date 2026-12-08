<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\fsr\FsrCustomerEmiPending;
use App\Models\fsr\FsrDayMessageReportCount;
use App\Models\fsr\FsrNewClient;

use App\Repositories\Admin\ActionTrailRepositoryInterface;
class SyncCustomerEmiPending extends Command
{
    protected $signature = 'emi:sync-fsr-emi-pending-customer';
    protected $description = 'Sync Customer EMI Pending Data';   
    protected ActionTrailRepositoryInterface $actionTrailRepository;

    public function __construct(ActionTrailRepositoryInterface $actionTrailRepository)
    {
        parent::__construct();
        $this->actionTrailRepository = $actionTrailRepository;
    }


    public function getEmiPendingCustomers($page = 1)
    {
        try {

            $url = "https://advance.fsrscore.com/api/customer-emi-info?page={$page}";

            $response = Http::timeout(120)->retry(3, 2000)->get($url);

            if (!$response->successful()) {

                Log::error('API Failed', [
                    'page' => $page,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            return $response->json();

        } catch (\Throwable $e) {

            Log::error('API Exception', [
                'page' => $page,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function processCustomers(array $customers)
    {
        $inserted = 0;
        $updated = 0;

        foreach ($customers as $customer) {

            try {

                $old = FsrCustomerEmiPending::where('customer_id', $customer['customer_id'])
                    ->where('imei1', $customer['imei1'])
                    ->where('emi_date', $customer['emi_date'])
                    ->first();

                if ($old && (($old->emi_status === $customer['emi_status']) || ($old->emi_status === 'PAID'))) {
                    continue; // Skip if emi_status is the same
                }

                $model = FsrCustomerEmiPending::updateOrCreate(

                    [
                        'customer_id'      => $customer['customer_id'],
                        'imei1'            => $customer['imei1'],
                        'emi_date'         => $customer['emi_date'],
                    ],

                    [
                        'customer_name'    => $customer['customer_name'],
                        'imei2'            => $customer['imei2'],
                        'email'            => $customer['email'],
                        'mobile'           => $customer['mobile'],
                        'emi_amount'       => $customer['emi_amount'],
                        'emi_status'       => $customer['emi_status'],
                        'product_type'     => $customer['product_type'],
                        'retailer_name'    => $customer['retailer_name'],
                        'retailer_mobile'  => $customer['retailer_mobile'],
                        
                    ]
                );

                if ($old) {
                    $updated++;
                } else {
                    $inserted++;
                }

                $this->actionTrailRepository->storeActionTrail([
                    'table_name' => 'fsr_customer_emi_pendings',
                    'reference_id' => $customer['customer_id'],
                    'action' => $old ? 'edit' : 'add',
                    'updated_by' => 1,
                    'updated_by_role_id' => 1,
                    'old_details' => $old ? $old->toArray() : [],
                    'details' => $model->toArray(),
                ]);

            } catch (\Throwable $e) {

                Log::error('Customer Sync Failed', [
                    'customer_id' => $customer['customer_id'] ?? '',
                    'page_customer' => $customer,
                    'error' => $e->getMessage(),
                ]);

                continue;
            }
        }

        return [
            'inserted' => $inserted,
            'updated' => $updated
        ];
    }
 
   
    public function createMessageReportCount()
    {
        try {
            $currentDate     = now()->toDateString();
            $before5DaysDate = now()->subDays(4)->toDateString();
            $after3DaysDate  = now()->addDays(3)->toDateString();

            // Today's messages
            $todayCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                ->where('emi_date', $currentDate)
                ->count();

            // After 3 days
            $afterCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                ->where('emi_date', $after3DaysDate)
                ->count();

            // Before 4 days
            $beforeCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                ->where('emi_date', $before5DaysDate)
                ->count();

            $totalMessages = $todayCount + $beforeCount + $afterCount;

            $reportCount = FsrDayMessageReportCount::updateOrCreate(
                ['date' => $currentDate],
                [
                    'total_message'  => $totalMessages,
                    'before_message' => $beforeCount,
                    'today_message'  => $todayCount,
                    'after_message'  => $afterCount,
                    'sent_message'   => 0,
                    'failed_message' => 0,
                    'status'         => 'active',
                    'created_by'     => 1,
                    'updated_by'     => 1,
                ]
            );

            // Log::info('Message Report Count Created/Updated', [
            //     'date' => $currentDate,
            //     'report_count_id' => $reportCount->id,
            // ]);
        } catch (\Throwable $e) {
            Log::error('Failed to Create Message Report Count', [
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
                'file'  => $e->getFile(),
            ]);
        }
    }

    public function handle()
    {
        try {

            set_time_limit(0);
            ini_set('max_execution_time', 0);

            //Log::info('========== EMI Sync Started ==========');

         
            $page = 1;
            $totalInserted = 0;
            $totalUpdated = 0;

            while (true) {

                //Log::info("Fetching Page : {$page}");

                $response = $this->getEmiPendingCustomers($page);

                if (!$response || !isset($response['data'])) {

                    Log::error("Invalid API response on page {$page}");
                    break;
                }

                $records = $response['data']['data'] ?? [];

                if (empty($records)) {

                    Log::info("No records found on page {$page}");
                    break;
                }

                $result = $this->processCustomers($records);

                $totalInserted += $result['inserted'];
                $totalUpdated += $result['updated'];

                // Log::info("Page {$page} Completed", [
                //     'Inserted' => $result['inserted'],
                //     'Updated'  => $result['updated']
                // ]);

                if ($page >= ($response['data']['last_page'] ?? 1)) {
                    break;
                }

                $page++;

            }

            Log::info('========== EMI Sync Completed ==========', [
                'Inserted' => $totalInserted,
                'Updated'  => $totalUpdated,
                'Pages'    => $page
            ]);
            $this->createMessageReportCount();

        } catch (\Throwable $e) {

            Log::error('EMI Sync Failed', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);
        }
    }

}