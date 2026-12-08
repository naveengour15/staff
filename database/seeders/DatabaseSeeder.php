<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use App\Models\Country;
use App\Models\State;
use App\Models\City;

use Database\Factories\CountryDataProvider;
use Database\Factories\StateDataProvider;
use Database\Factories\CityDataProvider;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         // 1. Countries (Primary Key 'id' handles duplicates automatically)
            Country::insertOrIgnore(CountryDataProvider::data());

            // 2. States (PHP-side deduplication)
            $stateData = StateDataProvider::data();
            $existingStateKeys = State::get(['country_id', 'name'])
                ->map(fn($s) => "{$s->country_id}:{$s->name}")
                ->flip()
                ->toArray();

            $statesToInsert = array_filter($stateData, fn($s) => !isset($existingStateKeys["{$s['country_id']}:{$s['name']}"]));
            if (!empty($statesToInsert)) {
                State::insert($statesToInsert);
            }

            // 3. Cities (Map state names → IDs, then deduplicate)
            $stateMap = State::pluck('id', 'name')->toArray();
            $rawCityData = CityDataProvider::data();

            $preparedCities = [];
            foreach ($rawCityData as $city) {
                if (isset($stateMap[$city['state']])) {
                    $preparedCities[] = [
                        'state_id'   => $stateMap[$city['state']],
                        'name'       => $city['name'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            // Filter out cities that already exist
            $existingCityKeys = City::get(['state_id', 'name'])
                ->map(fn($c) => "{$c->state_id}:{$c->name}")
                ->flip()
                ->toArray();

            $finalCities = array_filter($preparedCities, fn($c) => !isset($existingCityKeys["{$c['state_id']}:{$c['name']}"]));

            if (!empty($finalCities)) {
                foreach (array_chunk($finalCities, 1000) as $chunk) {
                    City::insert($chunk);
                }
            }


        DB::table('admin_users')->updateOrInsert(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Chalo@321#'),
                'role' => 'superadmin',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

          $this->call([
              FsrClientRoleSeeder::class,
              DepartmentSeeder::class,
              EmployeeSeeder::class,
          ]);
    }
}
