<?php

use App\Domain\Pennant\Constants\FeatureNames;
use App\Domain\Pennant\FeatOneV1\Controllers\FeatOneControllerV1;
use Illuminate\Support\Facades\Route;
use Laravel\Pennant\Middleware\EnsureFeaturesAreActive;

Route::get('feat-ones/{feat_one}/view', [FeatOneControllerV1::class, 'show'])
    ->whereNumber('feat_one')
    ->name('feat-ones.show')
    ->middleware(EnsureFeaturesAreActive::using(FeatureNames::FEAT_ONE_V1->value));
