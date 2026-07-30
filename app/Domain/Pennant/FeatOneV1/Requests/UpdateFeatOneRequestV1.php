<?php

namespace App\Domain\Pennant\FeatOneV1\Requests;

use App\Http\Requests\UpdateFeatOneRequest;

class UpdateFeatOneRequestV1 extends UpdateFeatOneRequest
{
    public function rules(): array
    {
        return [
            'field3' => ['required'],
            'field4' => ['required'],
        ];
    }
}
