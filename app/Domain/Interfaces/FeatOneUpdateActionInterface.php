<?php

namespace App\Domain\Interfaces;

interface FeatOneUpdateActionInterface
{
    public function prepare(array $data, int $id): static;

    public function execute(): void;
}
