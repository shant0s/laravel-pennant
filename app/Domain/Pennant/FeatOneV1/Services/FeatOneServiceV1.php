<?php

namespace App\Domain\Pennant\FeatOneV1\Services;

use App\Domain\Services\FeatOne\FeatOneService;
use App\Models\FeatOne;

class FeatOneServiceV1 extends FeatOneService
{
    public function view(int $id): FeatOne
    {
        return FeatOne::findOrFail($id);
    }
}
