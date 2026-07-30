<?php

namespace App\Http\Controllers;

use App\Domain\Interfaces\FeatOneCreateActionInterface;
use App\Domain\Interfaces\FeatOneServiceInterface;
use App\Domain\Interfaces\FeatOneUpdateActionInterface;
use App\Domain\Interfaces\StoreFeatOneRequestInterface;
use App\Domain\Interfaces\UpdateFeatOneRequestInterface;

class FeatOneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(FeatOneServiceInterface $featOneService)
    {
        $data =  $featOneService->list();

        return view('featone.list', [
            'data' => $data,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('featone.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFeatOneRequestInterface $request, FeatOneCreateActionInterface $action)
    {
        $data = $request->validated();

        $action->prepare($data)
            ->execute();

        return redirect()->route('feat-ones.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id, FeatOneServiceInterface $featOneService)
    {
        $data = $featOneService->view($id);

        return view('featone.edit', [
            'data' => $data,
            'id'   => $id,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFeatOneRequestInterface $request, int $id, FeatOneUpdateActionInterface $action)
    {
        $data = $request->validated();
        $action->prepare($data, $id)
            ->execute();

        return redirect()->route('feat-ones.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    // Final State: Remove this
    // public function destroy(int $id)
    // {
    //     FeatOne::findOrFail($id)
    //         ->delete();

    //     return redirect()->route('feat-ones.index');
    // }

    /**
     * Display the specified resource.
     */
    // Final State: Add this
    public function show(int $id, FeatOneServiceInterface $featOneService)
    {
        $data = $featOneService->view($id);

        // Final State: Add this
        return view('featone.view', [
            'data' => $data,
        ]);
    }
}
