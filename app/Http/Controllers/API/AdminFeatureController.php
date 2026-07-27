<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use Laravel\Pennant\Feature;

class AdminFeatureController extends Controller
{
    public function enable(Organization $organization, string $feature)
    {
        Feature::for($organization)->activate($feature);

        return response()->json([
            'message' => 'Feature enabled successfully.',
            'organization_id' => $organization->id,
            'feature' => $feature,
        ]);
    }

    public function enableForUser(User $user, string $feature)
    {
        Feature::for($user)->activate($feature);

        return response()->json([
            'message' => 'Feature enabled successfully.',
            'user_id' => $user->id,
            'feature' => $feature,
        ]);
    }

    public function disable(Organization $organization, string $feature)
    {
        Feature::for($organization)->deactivate($feature);

        return response()->json([
            'message' => 'Feature disabled successfully.',
            'organization_id' => $organization->id,
            'feature' => $feature,
        ]);
    }

    public function disableForUser(User $user, string $feature)
    {
        Feature::for($user)->deactivate($feature);

        return response()->json([
            'message' => 'Feature disabled successfully.',
            'user_id' => $user->id,
            'feature' => $feature,
        ]);
    }
}

?>
