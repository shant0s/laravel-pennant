<?php

namespace App\Domain\Services\FeatOne;

use App\Domain\Interfaces\FeatOneUpdateActionInterface;
use App\Models\FeatOne;

class FeatOneUpdateAction implements FeatOneUpdateActionInterface
{
    protected array $dto = [];

    protected int $id;

    public function prepare(array $dto, int $id): static
    {
        $this->dto = [
            'field1' => $dto['field1'],
            'field2' => $dto['field2'],
            // Final State: Add this
            'field3' => $dto['field3'],
            'field4' => $dto['field4'],
        ];

        $this->id  = $id;

        return $this;
    }

    public function execute(): void
    {
        FeatOne::findOrFail($this->id)->update($this->dto);
    }
}
