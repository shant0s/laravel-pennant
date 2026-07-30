<?php

namespace App\Domain\Pennant\FeatOneV1\Requests;

use App\Domain\Interfaces\UpdateFeatOneRequestInterface;
use App\Http\Requests\UpdateFeatOneRequest;
use Override;

class UpdateFeatOneRequestV1 extends UpdateFeatOneRequest implements UpdateFeatOneRequestInterface
{
    public function rules(): array
    {
        $rules = parent::rules();

        return [
            ...$rules,
            'field3' => ['required'],
            'field4' => ['required'],
        ];
    }

    #[Override]
    public function validated($key = null, $default = null): array
    {
        return parent::validated($key, $default);
    }
}
