<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Information Technology',
                'code' => 'IT',
                'head_name' => 'Nirmal Prajapati',
                'description' => 'Software development, infrastructure, and technical operations',
                'is_active' => true,
            ],
            [
                'name' => 'Operations',
                'code' => 'OPS',
                'head_name' => 'Bodhika Manjrekar',
                'description' => 'Day-to-day operations, logistics, and process management',
                'is_active' => true,
            ],
            [
                'name' => 'Customer Support',
                'code' => 'CS',
                'head_name' => 'Bodhika Manjrekar',
                'description' => 'Customer service, technical support, and client relations',
                'is_active' => true,
            ],
            [
                'name' => 'Human Resources',
                'code' => 'HR',
                'head_name' => 'Aishwarya Bavne',
                'description' => 'Employee management, recruitment, and organizational development',
                'is_active' => true,
            ],
            [
                'name' => 'Business Development',
                'code' => 'BD',
                'head_name' => 'Bodhika Manjrekar',
                'description' => 'Strategic partnerships, market expansion, and growth initiatives',
                'is_active' => true,
            ],
            [
                'name' => 'Sales',
                'code' => 'SAL',
                'head_name' => 'Rehbar Yar Khan',
                'description' => 'Business development, client acquisition, and revenue generation',
                'is_active' => true,
            ],
            [
                'name' => 'Accounts',
                'code' => 'ACC',
                'head_name' => 'Sandesh Dua',
                'description' => 'Financial planning, accounting, and budget management',
                'is_active' => true,
            ],
            [
                'name' => 'Digital Marketing',
                'code' => 'DM',
                'head_name' => 'Divyansh Shrivastava',
                'description' => 'Online marketing, social media, and brand management',
                'is_active' => true,
            ],
        ];

        foreach ($departments as $dept) {
            \App\Models\Department::updateOrCreate(
                ['name' => $dept['name']],
                $dept
            );
        }
    }
}
