<?php

namespace App\Http\Controllers;

use App\Domain\Services\FeatOne\FeatOneCreateAction;
use App\Domain\Services\FeatOne\FeatOneService;
use App\Domain\Services\FeatOne\FeatOneUpdateAction;
use App\Http\Requests\StoreFeatOneRequest;
use App\Http\Requests\UpdateFeatOneRequest;
use App\Models\FeatOne;

class FeatOneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(FeatOneService $featOneService)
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
    public function store(StoreFeatOneRequest $request, FeatOneCreateAction $action)
    {
        $data = $request->validated();
        $action->prepare($data)
            ->execute();

        return redirect()->route('feat-ones.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id, FeatOneService $featOneService)
    {
        $data = $featOneService->view($id);

        return view('featone.view', [
            'data' => $data,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id, FeatOneService $featOneService)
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
    public function update(UpdateFeatOneRequest $request, int $id, FeatOneUpdateAction $action)
    {
        $data = $request->validated();
        $action->prepare($data, $id)
            ->execute();

        return redirect()->route('feat-ones.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FeatOne $featOne)
    {
        //
    }
}
