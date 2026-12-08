<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use App\Models\fsr\FsrNewClient;
use App\Models\fsr\FsrClientRole;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

use App\Repositories\Admin\ActionTrailRepositoryInterface;

class SyncClint extends Command
{
    
    protected $signature = 'app:sync-client';
    protected $description = 'Sync Client Data';  
     protected ActionTrailRepositoryInterface $actionTrailRepository;

    public function __construct(ActionTrailRepositoryInterface $actionTrailRepository)
    {
        parent::__construct();
        $this->actionTrailRepository = $actionTrailRepository;
    }


    public function getPendingClients($page = 1)
    {
        try {

            $url = "https://advance.fsrscore.com/api/users-info?page={$page}";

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

    public function processClients(array $clients)
    {
        $inserted = 0;
        $updated = 0;

        foreach ($clients as $client) {

            try {
               
                $old = FsrNewClient::where('email', $client['email'])
                    ->where('mobile', $client['mobile'])
                    ->first();

                if ($old && ($old->address1 === $client['address1'] 
                    && $old->address2 === $client['address2'] 
                    && $old->city_name === $client['city_name'] 
                    && $old->state_name === $client['state_name'] 
                    && $old->country_name === $client['country_name']
                    && $old->whatsapp === $client['whatsapp']
                    && $old->fl_balance === $client['fl_balance']
                    && $old->antitheft_balance === $client['antitheft_balance']
                    && $old->apple_balance === $client['apple_balance']
                    && $old->fl_plus_balance === $client['fl_plus_balance']
                    && $old->channel_fullname === $client['channel_fullname']
                    && $old->channel_role_name === $client['channel_role_name']
                    && $old->channel_fl_balance === $client['channel_fl_balance']
                    && $old->channel_antitheft_balance === $client['channel_antitheft_balance']
                    && $old->channel_apple_balance === $client['channel_apple_balance']
                    && $old->channel_fl_plus_balance === $client['channel_fl_plus_balance']
                    )) {
                    continue; // Skip if all addresses are the same
                }

                $role = FsrClientRole::where('role_name', $client['role_name'])->first();
                if(!$role){
                    $role = FsrClientRole::create(
                        [
                            'role_name' =>  $client['role_name'],
                            'role_description' =>  $client['role_description'],
                            'role_status' =>  $client['role_status'],
                            'created_by' =>  1,
                            'updated_by' =>  1,
                        ]);
                }
                $channelClient = FsrNewClient::where('fsr_user_id', $client['channel_user_id'])
                    ->orWhere('fullname', $client['channel_fullname'])
                    ->first();

                $model = FsrNewClient::updateOrCreate(
                    [
                        'email'      => $client['email'],
                        'mobile'      => $client['mobile'], 
                    ],
                    [
                        'fsr_user_id'   => $client['user_id'],
                        'role_id'       => $role ? $role->id : null,
                        'role_name'     => $role ? $role->role_name : null,
                        'fullname'      => $client['fullname'],
                        'company_name'  => $client['company_name'],
                        'whatsapp'      => $client['whatsapp'],
                        'address1'      => $client['address1'],
                        'address2'      => $client['address2'],
                        'city_name'     => $client['city_name'],
                        'state_name'    => $client['state_name'],
                        'country_name'  => $client['country_name'],
                        'fl_balance'    => $client['fl_balance'],
                        'antitheft_balance' => $client['antitheft_balance'],
                        'apple_balance'     => $client['apple_balance'],
                        'fl_plus_balance'   => $client['fl_plus_balance'],
                        'channel_client_id' => $channelClient ? $channelClient->id : null,
                        'channel_user_id'   => $client['channel_user_id'],
                        'channel_fullname'  => $client['channel_fullname'],
                        'channel_role_name' => $client['channel_role_name'],
                        'channel_fl_balance'=> $client['channel_fl_balance'],
                        'channel_antitheft_balance'=> $client['channel_antitheft_balance'],
                        'channel_apple_balance'    => $client['channel_apple_balance'],
                        'channel_fl_plus_balance'  => $client['channel_fl_plus_balance'],                        
                        'status'        => 'active',
                        'created_by'    => 1,
                        'updated_by'    => 1,                   
                    ]
                );

                if ($old) {
                    $updated++;
                } else {
                    $inserted++;
                }

                $this->actionTrailRepository->storeActionTrail([
                    'table_name' => 'fsr_new_clients',
                    'reference_id' => $model->id,
                    'action' => $old ? 'edit' : 'add',
                    'updated_by' => 1,
                    'updated_by_role_id' => 1,
                    'old_details' => $old ? $old->toArray() : [],
                    'details' => $model->toArray(),
                ]);

            } catch (\Throwable $e) {

                Log::error('Customer Sync Failed', [
                    'customer_id' => $client['customer_id'] ?? '',
                    'page_customer' => $client,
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

    public function handle()
    {
        try {

            set_time_limit(0);
            ini_set('max_execution_time', 0);
            Log::info('========== Client Sync Started ==========');

            $page = 1;
            $totalInserted = 0;
            $totalUpdated = 0;
            while (true) {

                Log::info("Fetching Page : {$page}");

                $response = $this->getPendingClients($page);

                if (!$response || !isset($response['data'])) {

                    Log::error("Invalid API response on page {$page}");
                    break;
                }

                $records = $response['data']['data'] ?? [];
                if (empty($records)) {

                    Log::info("No records found on page {$page}");
                    break;
                }

                $result = $this->processClients($records);

                $totalInserted += $result['inserted'];
                $totalUpdated += $result['updated'];

                Log::info("Page {$page} Completed", [
                    'Inserted' => $result['inserted'],
                    'Updated'  => $result['updated']
                ]);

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

        } catch (\Throwable $e) {

            Log::error('EMI Sync Failed', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);
        }
    }
}
