<?php

namespace App\Domain\Services\FeatOne;

use App\Domain\Interfaces\FeatOneCreateActionInterface;
use App\Models\FeatOne;

class FeatOneCreateAction implements FeatOneCreateActionInterface
{
    protected array $dto = [];

    public function setDto(array $data): static
    {
        $this->dto = $data;

        return $this;
    }

    public function prepare(array $dto): static
    {
        $this->setDto([
            'field1' => $dto['field1'],
            'field2' => $dto['field2'],
            // Final State: Add this
            'field3' => $dto['field3'],
            'field4' => $dto['field4'],
        ]);

        return $this;
    }

    public function execute(): void
    {
        FeatOne::create($this->dto);
    }
}
