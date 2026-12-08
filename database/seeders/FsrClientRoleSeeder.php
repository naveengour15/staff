<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FsrClientRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $roles = [
            ['id' => 2, 'role_name' => 'Master Distributor', 'role_description' => 'Master Distributor', 'role_status' => 'ACTIVE', 'created_by' => 1, 'updated_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'role_name' => 'National Distributor', 'role_description' => 'National Distributor', 'role_status' => 'ACTIVE', 'created_by' => 1, 'updated_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'role_name' => 'Super Distributor', 'role_description' => 'Super Distributor', 'role_status' => 'ACTIVE', 'created_by' => 1, 'updated_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'role_name' => 'Distributor', 'role_description' => 'Distributor', 'role_status' => 'ACTIVE', 'created_by' => 1, 'updated_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'role_name' => 'FOS', 'role_description' => 'FOS', 'role_status' => 'ACTIVE', 'created_by' => 1, 'updated_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'role_name' => 'Retailer', 'role_description' => 'Retailer', 'role_status' => 'ACTIVE', 'created_by' => 1, 'updated_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'role_name' => 'Mini Retailer', 'role_description' => 'Mini Retailer', 'role_status' => 'ACTIVE', 'created_by' => 1, 'updated_by' => 1, 'created_at' => $now, 'updated_at' => $now],  
        ];

        DB::table('fsr_client_role')->insertOrIgnore($roles);
    }
}
