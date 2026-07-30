<?php

namespace App\Domain\Pennant\FeatOneV1\Services;

use App\Domain\Interfaces\FeatOneUpdateActionInterface;
use App\Domain\Services\FeatOne\FeatOneUpdateAction;
use Override;

class FeatOneUpdateActionV1 extends FeatOneUpdateAction implements FeatOneUpdateActionInterface
{
    protected array $dto = [];

    protected int $id;

    #[Override]
    public function prepare(array $dto, int $id): static
    {
        parent::prepare($dto, $id);

        $this->dto = [
            ...$this->dto,
            'field3' => $dto['field3'],
            'field4' => $dto['field4'],
        ];

        return $this;
    }
}
