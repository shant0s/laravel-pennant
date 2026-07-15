<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Laravel\Pennant\Feature;

class AdminFeatureController extends Controller
{
    public function enable(User $user, string $feature)
    {
        Feature::for($user)->activate($feature);

        return response()->json([
            'message' => 'Feature enabled successfully.',
            'user_id' => $user->id,
            'feature' => $feature,
        ]);
    }

    public function disable(User $user, string $feature)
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