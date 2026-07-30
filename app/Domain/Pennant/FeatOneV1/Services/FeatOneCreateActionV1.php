<?php

namespace App\Domain\Pennant\FeatOneV1\Services;

use App\Domain\Interfaces\FeatOneCreateActionInterface;
use App\Domain\Services\FeatOne\FeatOneCreateAction;
use Override;

class FeatOneCreateActionV1 extends FeatOneCreateAction implements FeatOneCreateActionInterface
{
    protected array $dto = [];

    #[Override]
    public function prepare(array $dto): static
    {
        parent::prepare($dto);
        $this->dto = [
            ...$this->dto,
            'field3' => $dto['field3'],
            'field4' => $dto['field4'],
        ];

        return $this;
    }
}
