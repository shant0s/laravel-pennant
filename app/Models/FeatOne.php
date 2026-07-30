<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeatOne extends Model
{
    protected $table = 'feat_one';

    protected $fillable = [
        'field1',
        'field2',
        'field3', // for feat-one-v1
        'field4', // for feat-one-v1
    ];
}
