<?php

namespace App\Domain\Pennant\FeatOneV1\Requests;

use App\Domain\Interfaces\StoreFeatOneRequestInterface;
use App\Http\Requests\StoreFeatOneRequest;
use Override;

class StoreFeatOneRequestV1 extends StoreFeatOneRequest implements StoreFeatOneRequestInterface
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
