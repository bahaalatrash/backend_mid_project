<?php

namespace App\Services;

use App\Http\Requests\SpaceStoreRequest;
use App\Http\Requests\SpaceUpdateRequest;
use App\Models\Space;

class SpaceService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }


    public function store (int $centerId, SpaceStoreRequest $request)
    {
        Space::query()->create($request->validated());
    }

   public function update (int $id, SpaceUpdateRequest $request)
    {
        Space::find($id)->update($request->validated());
    }

    public function destroy(int $id)
    {
        Space::find($id)->delete();
    }

    public function index(){
        return Space::all();
    }
    public function spacesForCenter(int $centerId){
        return Space::where('center_id', $centerId)->get();
    }

    public function show(int $id){
        return Space::find($id);
    }
}
