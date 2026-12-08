<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AssetItemsSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // 📝 Har asset ek alag row ke roop me defined hai
        $rows = [
            [
                'name'        => 'Laptop',
                'description' => 'Office/Work Laptop',
                'qty'         => 20,
                'tenant_id'   => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Keyboard',
                'description' => 'Wired USB Keyboard',
                'qty'         => 50,
                'tenant_id'   => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Mouse',
                'description' => 'Optical USB Mouse',
                'qty'         => 50,
                'tenant_id'   => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Mobile',
                'description' => 'Company Smartphone',
                'qty'         => 15,
                'tenant_id'   => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Headphone',
                'description' => 'Wired/Wireless Headset with Mic',
                'qty'         => 30,
                'tenant_id'   => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Charger',
                'description' => 'Universal Laptop/Mobile Charger',
                'qty'         => 40,
                'tenant_id'   => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        DB::table('asset_items')->insert($rows);
    }
}