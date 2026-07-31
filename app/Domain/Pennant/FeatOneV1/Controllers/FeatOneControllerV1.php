<?php

namespace App\Domain\Pennant\FeatOneV1\Controllers;

use App\Domain\Interfaces\FeatOneServiceInterface;
use App\Domain\Pennant\Constants\FeatureNames;
use App\Http\Controllers\FeatOneController;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FeatOneControllerV1 extends FeatOneController
{
    public function destroy(int $id)
    {
        throw new NotFoundHttpException();
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id, FeatOneServiceInterface $featOneService)
    {
        $data = $featOneService->view($id);

        return view(FeatureNames::FEAT_ONE_V1->value.'::view', [
            'data' => $data,
        ]);
    }
}
