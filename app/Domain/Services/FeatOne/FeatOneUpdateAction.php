<?php

namespace App\Domain\Services\FeatOne;

use App\Models\FeatOne;

class FeatOneUpdateAction
{
    private array $dto = [];

    private int $id;

    public function prepare(array $dto, int $id): self
    {
        $this->dto = $dto;
        $this->id  = $id;

        return $this;
    }

    public function execute(): void
    {
        FeatOne::findOrFail($this->id)->update($this->dto);
    }
}
