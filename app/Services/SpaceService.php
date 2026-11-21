<?php

namespace App\Services;

use App\Http\Requests\SpaceStoreRequest;
use App\Http\Requests\SpaceUpdateRequest;
use App\Models\Center;
use App\Models\Space;
use Illuminate\Http\Request;

class SpaceService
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
        return Space::all();
    }

    public function find(int $id)
    {
        return Space::find($id);
    }


    public function store(SpaceStoreRequest $request)
    {
        Space::query()->create($request->validated());
    }

    public function update(int $id, SpaceUpdateRequest $request)
    {
        Space::query()->where('id', $id)->update($request->validated());
    }

    public function destroy(int $id)
    {
        Space::find($id)->delete();
    }



    public function spacesByCenter(int $centerId)
    {
        return Space::where('center_id', $centerId)->get();
    }

    public function show(int $id)
    {
        return Space::find($id);
    }

    public function spaceDetails(int $id)
    {
        return Space::query()->where('id', $id)->with('center')->first();
    }
    public function getSpacesByCenter(Request $request)
    {
        $center = Center::query()->where('name', $request->center_name)->first();
        return $center->spaces;
    }


    public function filter(string $name)
    {
        $center = Center::query()->where('name', $name)->first();
        return $center->spaces;
    }
}
