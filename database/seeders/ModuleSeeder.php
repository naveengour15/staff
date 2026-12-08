<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [

            [
                'name' => 'Employees',
                'slug' => 'employees',
            ],
            
            [
                'name' => 'Departments',
                'slug' => 'departments',
            ],
            
            [
                'name' => 'Document Tracker',
                'slug' => 'document-tracker',
            ],

             [
                'name' => 'Onboarding Tracker',
                'slug' => 'onboarding-tracker',
            ],

             [
                'name' => 'Asset Assign',
                'slug' => 'asset-assign',
            ],

              [
                'name' => 'Holiday',
                'slug' => 'holiday',
            ],

            [
                'name' => 'Attendance',
                'slug' => 'attendance',
            ],

            [
                'name' => 'Leave Applications',
                'slug' => 'leaves-applications',
            ],

            [
                'name' => 'Payroll & TA',
                'slug' => 'payroll',
            ],

            [
                'name' => 'Travel Claims',
                'slug' => 'travel-claims',
            ],

            [
                'name' => 'Ticket Trails',
                'slug' => 'ticket-trails',
            ],

            [
                'name' => 'Performance & KRA',
                'slug' => 'performance',
            ],

            [
                'name' => 'Compliance & Legal',
                'slug' => 'compliance',
            ],

            [
                'name' => 'Dispute Register',
                'slug' => 'disputes',
            ],

            [
                'name' => 'Offboarding & FNF',
                'slug' => 'offboarding',
            ],

            [
                'name' => 'Communications',
                'slug' => 'communication',
            ],

            [
                'name' => 'Reports',
                'slug' => 'reports',
            ],

            [
                'name' => 'Roles',
                'slug' => 'roles',
            ],

            [
                'name' => 'Roles Access',
                'slug' => 'roles-access',
            ],

            [
                'name' => 'Tasks',
                'slug' => 'tasks',
            ],

            [
                'name' => 'Visits',
                'slug' => 'visits',
            ],

        ];

        foreach ($modules as $module) {

            Module::updateOrCreate(
                ['slug' => $module['slug']],
                [
                    'name' => $module['name'],
                    'status' => 'active',
                ]
            );

        }
    }
}