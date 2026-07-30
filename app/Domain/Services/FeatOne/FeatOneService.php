<?php

namespace App\Domain\Services\FeatOne;

use App\Models\FeatOne;
use Illuminate\Database\Eloquent\Collection;

class FeatOneService
{
    /**
     * Summary of list
     *
     * @return Collection<int, FeatOne>
     */
    public function list(): Collection
    {
        return FeatOne::orderBy('id', 'DESC')->get();
    }

    public function view(int $id): FeatOne
    {
        return FeatOne::findOrFail($id);
    }
}
