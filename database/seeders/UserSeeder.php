<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Organization;
use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companyIds      = Company::get()->pluck('id')->toArray();
        $organizationIds = Organization::get()->pluck('id')->toArray();

        User::where('email', 'test@test.com')
            ->firstOrCreate([
                'password' => Hash::make('password'),
                'name'     => 'Test User',
                'email'    => 'test@test.com',
            ]);

        User::where('email', 'test1@test.com')
            ->firstOrCreate([
                'password' => Hash::make('password'),
                'name'     => 'Test User 1',
                'email'    => 'test1@test.com',
            ]);
        // users without organization id or company id
        UserFactory::new([
            'organization_id' => null,
            'company_id'      => null,
        ])->count(10)
            ->create();

        // users with organization id
        for ($i = 0; $i < 10; $i++) {
            UserFactory::new()
                ->withOrganization(Arr::random($organizationIds))
                ->create();
        }

        // users with company id
        for ($i = 0; $i < 10; $i++) {
            UserFactory::new()
                ->withCompany(Arr::random($companyIds))
                ->create();
        }

        // users with both organization id and company id
        for ($i = 0; $i < 10; $i++) {
            UserFactory::new()
                ->withOrganization(Arr::random($organizationIds))
                ->withCompany(Arr::random($companyIds))
                ->create();
        }
    }
}
