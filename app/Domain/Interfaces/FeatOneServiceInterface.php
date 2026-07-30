<?php

namespace App\Domain\Interfaces;

use App\Models\FeatOne;
use Illuminate\Database\Eloquent\Collection;

interface FeatOneServiceInterface
{
    /**
     * Summary of list
     *
     * @return Collection<int, FeatOne>
     */
    public function list(): Collection;

    public function view(int $id): ?FeatOne;
}
