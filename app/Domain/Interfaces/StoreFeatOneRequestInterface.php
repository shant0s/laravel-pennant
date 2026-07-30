<?php

namespace App\Domain\Interfaces;

interface StoreFeatOneRequestInterface
{
    public function validated($key = null, $default = null): array;
}
