<?php

namespace App\Domain\Pennant\Constants;

enum FeatureNames: string
{
    case FEAT_ONE_V1      = 'feat-one-v1';
    case SOME_RANDOM_FEAT = 'some-random-feat';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
