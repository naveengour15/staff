<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PolicyTermsConditionSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $policies = [
            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms-conditions',
                'description' => '<p>Standard terms and conditions for using our services. By accessing this platform, you agree to comply with these guidelines.</p>',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Official Rule Book & Code of Conduct',
                'slug' => 'official-rule-book-code-of-conduct',
                'description' => '<p>All employees must maintain professionalism, follow workplace policies, and adhere to the company code of conduct at all times.</p>',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'POSH POLICY',
                'slug' => 'posh-policy',
                'description' => '<p>We maintain a zero-tolerance policy towards sexual harassment. All complaints will be handled confidentially by the Internal Complaints Committee (ICC) as per POSH Act 2013.</p>',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Travel Allowance Policy',
                'slug' => 'travel-allowance-policy',
                'description' => '<p>Employees are eligible for travel reimbursement as per company guidelines. Submit claims with valid receipts within 15 days of travel completion.</p>',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        // 🔹 Direct insert into table
        DB::table('policy_terms_conditions')->insert($policies);
    }
}