<?php

namespace App\Domain\Services\FeatOne;

use App\Models\FeatOne;

class FeatOneCreateAction
{
    private array $dto = [];

    public function prepare(array $dto): self
    {
        $this->dto = $dto;

        return $this;
    }

    public function execute(): void
    {
        FeatOne::create($this->dto);
    }
}
