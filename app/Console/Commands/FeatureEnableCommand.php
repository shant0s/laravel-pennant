<?php

namespace App\Console\Commands;

use App\Domain\Pennant\Constants\FeatureNames;
use App\Models\AvailableFeature;
use App\Models\Company;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;

#[Signature('feature:enable')]
#[Description('Enable a feature flag for specific users, organizations, and/or companies.')]
class FeatureEnableCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // 1. Select the feature to enable
        $featureName = $this->choice(
            'Which feature would you like to enable?',
            FeatureNames::values(),
        );

        $feature = AvailableFeature::where('feature_name', $featureName)->first();

        if (!$feature) {
            $this->error("Feature [{$featureName}] not found in the database. Run the seeder first.");

            return self::FAILURE;
        }

        // 2. Collect user IDs (searchable by email)
        $userIds = $this->collectIds(
            label: 'Users',
            searchPrompt: 'Search user by email (leave empty to skip)',
            searchCallback: fn (string $term) => User::where('email', 'like', "%{$term}%")
                ->limit(10)
                ->get(['id', 'email']),
            displayColumn: 'email',
        );

        // 3. Collect organization IDs (searchable by name)
        $organizationIds = $this->collectIds(
            label: 'Organizations',
            searchPrompt: 'Search organization by name (leave empty to skip)',
            searchCallback: fn (string $term) => Organization::where('name', 'like', "%{$term}%")
                ->limit(10)
                ->get(['id', 'name']),
            displayColumn: 'name',
        );

        // 4. Collect company IDs (searchable by name)
        $companyIds = $this->collectIds(
            label: 'Companies',
            searchPrompt: 'Search company by name (leave empty to skip)',
            searchCallback: fn (string $term) => Company::where('name', 'like', "%{$term}%")
                ->limit(10)
                ->get(['id', 'name']),
            displayColumn: 'name',
        );

        // 5. Merge with existing IDs (no duplicates) and persist
        $feature->update([
            'user_ids'         => array_values(array_unique(array_merge($feature->user_ids ?? [], $userIds))),
            'organization_ids' => array_values(array_unique(array_merge($feature->organization_ids ?? [], $organizationIds))),
            'company_ids'      => array_values(array_unique(array_merge($feature->company_ids ?? [], $companyIds))),
            'is_active'        => true,
        ]);

        $this->newLine();
        $this->info("Feature [{$featureName}] has been enabled.");
        $this->table(
            ['Scope', 'IDs added'],
            [
                ['Users', implode(', ', $userIds) ?: '—'],
                ['Organizations', implode(', ', $organizationIds) ?: '—'],
                ['Companies', implode(', ', $companyIds) ?: '—'],
            ],
        );

        return self::SUCCESS;
    }

    /**
     * Interactively collect IDs for a given scope by searching records.
     *
     * @param  callable(Collection):mixed  $searchCallback
     * @param  string  $displayColumn  Column used to display the search result options.
     *
     * @return int[]
     */
    private function collectIds(string $label, string $searchPrompt, callable $searchCallback, string $displayColumn): array
    {
        $selectedIds = [];

        $this->comment("── {$label} ──────────────────────────────────────");

        while (true) {
            $term = $this->ask($searchPrompt);

            if (blank($term)) {
                break;
            }

            $results = $searchCallback($term);

            if ($results->isEmpty()) {
                $this->warn("No {$label} found matching \"{$term}\".");

                continue;
            }

            // Build option list: "id – display_value"
            $options = $results->mapWithKeys(
                fn ($record) => [$record->id => "{$record->id} – {$record->{$displayColumn}}"]
            )->all();

            $options['__done__'] = '(done selecting)';

            $choice = $this->choice(
                "Select a {$label} entry (or choose done):",
                array_values($options),
            );

            if ($choice === '(done selecting)') {
                break;
            }

            // Extract the numeric ID from the chosen label "id – display_value"
            $id = (int) explode(' – ', $choice)[0];

            if (in_array($id, $selectedIds, true)) {
                $this->warn("ID {$id} is already selected.");
            } else {
                $selectedIds[] = $id;
                $this->line("  <info>✔</info> Added ID {$id}.");
            }

            if (!$this->confirm("Add another {$label}?", false)) {
                break;
            }
        }

        return $selectedIds;
    }
}
