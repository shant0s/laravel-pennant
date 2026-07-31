<?php

namespace App\Domain\Interfaces;

interface FeatOneCreateActionInterface
{
    public function prepare(array $dto): static;

    public function execute(): void;
}
