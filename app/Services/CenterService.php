<?php

namespace App\Services;

use App\Http\Requests\CenterStoreRequest;
use App\Http\Requests\CenterUpdateRequest;
use App\Models\Center;

class CenterService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function index()
    {
        return Center::all();
    }


    public function store(CenterStoreRequest $request)
    {
        return Center::query()->create($request->validated());
    }

    public function update(CenterUpdateRequest $request)
    {
        return Center::query()->update($request->validated());
    }

    public function destroy(int $id)
    {
        Center::find($id)->delete();
    }
    public function show(int $id)
    {
        return Center::find($id);
    }
}
