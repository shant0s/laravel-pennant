<?php

namespace Database\Seeders;

use App\Domain\Pennant\Constants\FeatureNames as ConstantsFeatureNames;
use App\Models\AvailableFeature;
use Illuminate\Database\Seeder;

class AvailableFeaturesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $values = ConstantsFeatureNames::values();

        foreach ($values as $value) {
            AvailableFeature::query()
                ->where('feature_name', $value)
                ->firstOrCreate([
                    'feature_name'     => $value,
                    'user_ids'         => [],
                    'organization_ids' => [],
                    'company_ids'      => [],
                    'is_active'        => 0,
                ]);
        }
    }
}
