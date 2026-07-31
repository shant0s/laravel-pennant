<?php

namespace App\Models;

use App\Domain\Pennant\Constants\FeatureNames;
use Illuminate\Database\Eloquent\Model;

class FeatOne extends Model
{
    protected $table = 'feat_one';

    protected $fillable = [
        'field1',
        'field2',
        'field3', // for FeatureNames::FEAT_ONE_V1
        'field4', // for FeatureNames::FEAT_ONE_V1
    ];
}
