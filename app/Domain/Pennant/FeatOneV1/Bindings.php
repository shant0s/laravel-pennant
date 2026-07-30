<?php

use App\Domain\Interfaces\FeatOneCreateActionInterface;
use App\Domain\Interfaces\FeatOneServiceInterface;
use App\Domain\Interfaces\FeatOneUpdateActionInterface;
use App\Domain\Interfaces\StoreFeatOneRequestInterface;
use App\Domain\Interfaces\UpdateFeatOneRequestInterface;
use App\Domain\Pennant\Constants\FeatureNames;
use App\Domain\Pennant\FeatOneV1\Requests\StoreFeatOneRequestV1;
use App\Domain\Pennant\FeatOneV1\Requests\UpdateFeatOneRequestV1;
use App\Domain\Pennant\FeatOneV1\Services\FeatOneCreateActionV1;
use App\Domain\Pennant\FeatOneV1\Services\FeatOneServiceV1;
use App\Domain\Pennant\FeatOneV1\Services\FeatOneUpdateActionV1;
use App\Domain\Services\FeatOne\FeatOneCreateAction;
use App\Domain\Services\FeatOne\FeatOneService;
use App\Domain\Services\FeatOne\FeatOneUpdateAction;
use App\Http\Requests\StoreFeatOneRequest;
use App\Http\Requests\UpdateFeatOneRequest;

return [
    'feature'  => FeatureNames::FEAT_ONE_V1->value,
    'bindings' => [
        [
            'interface'      => FeatOneCreateActionInterface::class,
            'implementation' => FeatOneCreateActionV1::class,
            'default'        => FeatOneCreateAction::class,
        ],
        [
            'interface'      => FeatOneUpdateActionInterface::class,
            'implementation' => FeatOneUpdateActionV1::class,
            'default'        => FeatOneUpdateAction::class,
        ],
        [
            'interface'      => FeatOneServiceInterface::class,
            'implementation' => FeatOneServiceV1::class,
            'default'        => FeatOneService::class,
        ],
        [
            'interface'      => StoreFeatOneRequestInterface::class,
            'implementation' => StoreFeatOneRequestV1::class,
            'default'        => StoreFeatOneRequest::class,
        ],
        [
            'interface'      => UpdateFeatOneRequestInterface::class,
            'implementation' => UpdateFeatOneRequestV1::class,
            'default'        => UpdateFeatOneRequest::class,
        ],
    ],
];
