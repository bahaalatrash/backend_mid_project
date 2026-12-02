<?php

namespace App\Services;

use App\Http\Requests\CenterStoreRequest;
use App\Http\Requests\CenterUpdateRequest;
use App\Models\Center;

class CenterService
{

    public function __construct()
    {
        //
    }
    public function index()
    {
        return Center::paginate(10);
    }
    public function ActiveCenters()
    {
        return Center::with('spaces')->where('status', 'active')->get();
    }

    public function store(CenterStoreRequest $request)
    {
        return Center::query()->create($request->validated());
    }
    //
    public function update(Center $center, CenterUpdateRequest $request)
    {
        return $center->update($request->validated());
    }
    //
    public function destroy(Center $center)
    {
        $center->delete();
    }
    //
    public function show(Center $center)
    {
        return $center->load('spaces');
    }
    // public function find(Center $id)
    // {
    //     return Center::find($id);
    // }
}
