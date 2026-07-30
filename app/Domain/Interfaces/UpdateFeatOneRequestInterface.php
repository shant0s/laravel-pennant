<?php

namespace App\Domain\Interfaces;

interface UpdateFeatOneRequestInterface
{
    public function validated($key = null, $default = null): array;
}
