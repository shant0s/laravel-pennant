<?php

use App\Domain\Pennant\Constants\FeatureNames;
use App\Domain\Pennant\FeatOneV1\Controllers\FeatOneControllerV1;

return [
    'feature' => FeatureNames::FEAT_ONE_V1->value,
    'routes'  => [
        [
            'route_name' => 'feat-ones.destroy',
            'controller' => FeatOneControllerV1::class,
            'action'     => 'destroy',
        ],
    ],
];
