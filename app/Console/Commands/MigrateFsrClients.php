<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MigrateFsrClients extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-fsr-clients';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate records from fsr_clients to fsr_new_clients';


    public function getChannelDetail($client, $roleName, $roles = [])
    {
        $hierarchy = [
            'Mini Retailer' => [
                ['field' => 'retailer', 'role' => 'Retailer'],
                ['field' => 'distributor_name', 'role' => 'Distributor'],
                ['field' => 'super_distributor_name', 'role' => 'Super Distributor'],
                ['field' => 'national_distributor', 'role' => 'National Distributor'],
                ['field' => 'master_distributor', 'role' => 'Master Distributor'],
            ],

            'Retailer' => [
                ['field' => 'distributor_name', 'role' => 'Distributor'],
                ['field' => 'super_distributor_name', 'role' => 'Super Distributor'],
                ['field' => 'national_distributor', 'role' => 'National Distributor'],
                ['field' => 'master_distributor', 'role' => 'Master Distributor'],
            ],

            'Distributor' => [
                ['field' => 'super_distributor_name', 'role' => 'Super Distributor'],
                ['field' => 'national_distributor', 'role' => 'National Distributor'],
                ['field' => 'master_distributor', 'role' => 'Master Distributor'],
            ],

            'Super Distributor' => [
                ['field' => 'national_distributor', 'role' => 'National Distributor'],
                ['field' => 'master_distributor', 'role' => 'Master Distributor'],
            ],

            'National Distributor' => [
                ['field' => 'master_distributor', 'role' => 'Master Distributor'],
            ],
        ];

        if (!isset($hierarchy[$roleName])) {
            return [
                'channel_fullname' => null,
                'channel_role_name' => null,
                'channel_client_id' => null,
            ];
        }

        $channelDetail = [
            'channel_fullname' => null,
            'channel_role_name' => null,
            'channel_client_id' => null,
        ];

        foreach ($hierarchy[$roleName] as $item) {
            $field = $item['field'];

            if (!empty($client->$field)) {
                $channelDetail['channel_fullname'] = $client->$field;
                $channelDetail['channel_role_name'] = $item['role'];
                break;
            }
        }

        if ($channelDetail['channel_fullname']) {
            $channelClient = DB::table('fsr_new_clients')
                ->where('fullname', $channelDetail['channel_fullname'])
                ->where('role_name', $channelDetail['channel_role_name'])
                ->first();

            $channelDetail['channel_client_id'] = $channelClient?->id;
        }

        return $channelDetail;
    }
    /**
     * Execute the console command.
     */
    

    public function handle()
    {
        $this->info('Starting migration from fsr_clients to fsr_new_clients...');

        try {
             set_time_limit(0);
            ini_set('max_execution_time', 0);
            // Get all roles mapped by role_name
            $roles = DB::table('fsr_client_role')->get()->keyBy('role_name');

            // Get all fsr_clients record
            $clients = DB::table('fsr_clients')->get();

            $migratedCount = 0;
            $failedCount = 0;

            foreach ($clients as $client) {

                try {

                    // Skip if mobile is empty
                    if (empty($client->mobile)) {
                        continue;
                    }

                    // Check fsr_clients.mobile in fsr_new_clients.mobile table
                    $exists = DB::table('fsr_new_clients')
                        ->where('mobile', $client->mobile)
                        ->exists();

                    if ($exists) {
                        Log::error('Client already exist.', [
                            'mobile' => $client->mobile ?? null,
                            'message' => 'duplicate entry',
                        ]);
                        continue;
                    }

                    $roleName = null;
                    $fullname = $client->shop_name ?? 'N/A';

                    // Check roles in order specified
                    if (!empty($client->mini_retailer)) {
                        $roleName = 'Mini Retailer';
                        $fullname = $client->mini_retailer;
                    } elseif (!empty($client->retailer)) {
                        $roleName = 'Retailer';
                        $fullname = $client->retailer;
                    } elseif (!empty($client->distributor_name)) {
                        $roleName = 'Distributor';
                        $fullname = $client->distributor_name;
                    } elseif (!empty($client->super_distributor_name)) {
                        $roleName = 'Super Distributor';
                        $fullname = $client->super_distributor_name;
                    } elseif (!empty($client->zonal_distributor)) {
                        $roleName = 'Zonal Distributor';
                        $fullname = $client->zonal_distributor;
                    } elseif (!empty($client->national_distributor)) {
                        $roleName = 'National Distributor';
                        $fullname = $client->national_distributor;
                    } elseif (!empty($client->master_distributor)) {
                        $roleName = 'Master Distributor';
                        $fullname = $client->master_distributor;
                    }

                    $channelDetail = $this->getChannelDetail($client, $roleName, $roles);

                    $roleId = null;
                    if ($roleName && isset($roles[$roleName])) {
                        $roleId = $roles[$roleName]->id;
                    }

                    // Generate unique email
                    $email = !empty($client->email)
                        ? $client->email
                        : $client->mobile . '@example.com';

                    if (DB::table('fsr_new_clients')->where('email', $email)->exists()) {
                        $parts = explode('@', $email);

                        if (count($parts) == 2) {
                            $email = $parts[0] . '+' . $client->mobile . '@' . $parts[1];
                        } else {
                            $email = $email . '+' . $client->mobile . '@example.com';
                        }
                    }

                    DB::table('fsr_new_clients')->insert([
                        'role_id'      => $roleId,
                        'role_name'    => $roleName ?? 'Unknown',
                        'fullname'     => $fullname,
                        'email'        => $email,
                        'mobile'       => $client->mobile,
                        'company_name' => $client->shop_name ?? 'N/A',
                        'address1'     => $client->address_1 ?? 'N/A',
                        'address2'     => $client->address_2 ?? '',
                        'city_name'    => $client->city ?? '',
                        'state_name'   => $client->state ?? '',
                        'country_name' => 'India',
                        'status'       => 'active',
                        'fl_balance'   => $client->fl_credit ?? 0,
                        'apple_balance'=> $client->apple_credit ?? 0,

                        'channel_client_id' => $channelDetail['channel_client_id'],
                        'channel_fullname'  => $channelDetail['channel_fullname'],
                        'channel_role_name' => $channelDetail['channel_role_name'],

                        'created_by' => 1,
                        'updated_by' => 1,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);

                    $migratedCount++;

                } catch (\Exception $e) {

                    $failedCount++;

                    Log::error('Client migration failed.', [
                        'client_id' => $client->id ?? null,
                        'mobile' => $client->mobile ?? null,
                        'shop_name' => $client->shop_name ?? null,
                        'message' => $e->getMessage(),
                        'line' => $e->getLine(),
                        'file' => $e->getFile(),
                        'trace' => $e->getTraceAsString(),
                    ]);

                    $this->error("Failed for mobile: {$client->mobile}");
                }
            }

            $this->info("Migration completed.");
            $this->info("Migrated: {$migratedCount}");
            $this->info("Failed: {$failedCount}");

        } catch (\Exception $e) {

            Log::critical('Migration command failed.', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->error('Migration failed: ' . $e->getMessage());
        }
    }
}
