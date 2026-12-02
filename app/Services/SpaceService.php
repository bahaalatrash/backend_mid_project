<?php

namespace App\Services;

use App\Http\Requests\SpaceStoreRequest;
use App\Http\Requests\SpaceUpdateRequest;
use App\Models\Booking;
use App\Models\Center;
use App\Models\Space;
use Illuminate\Http\Request;

class SpaceService
{

    public function __construct()
    {
        //
    }

    public function index()
    {
        return Space::paginate(10);
    }

    public function indexx(array $data)
    {
        return Space::query()->when(
            isset($data['center_name']),
            function ($query) use ($data) {
                $query->whereHas(
                    "center",
                    function ($query2) use ($data) {
                        $query2->where('name', $data['center_name']);
                    }
                );
            }
        )->get();
    }

    // public function find(int $id)
    // {
    //     return Space::find($id);
    // }


    public function store(SpaceStoreRequest $request)
    {
        Space::query()->create($request->validated());
    }

    public function update(Space $space, SpaceUpdateRequest $request)
    {
        $space->update($request->validated());
    }

    public function destroy(Space $space)
    {
        if ($space->bookings()->exists()) {
            return false;
        }


        $space->delete();
        return true;
    }



    // public function spacesByCenter(int $centerId)
    // {
    //     return Space::where('center_id', $centerId)->get();
    // }

    public function show(Space $space)
    {
        return $space->load('center');
    }

    // public function spaceDetails(int $id)
    // {
    //     return Space::query()->where('id', $id)->with('center')->first();
    // }
    // public function getSpacesByCenter(string $centerName)
    // {
    //     $center = Center::query()->where('name', $centerName)->first();
    //     return $center->spaces;
    // }


    // public function filter(string $name)
    // {
    //     $center = Center::query()->where('name', $name)->first();
    //     return $center->spaces;
    // }

    public function filter(Center $center)
    {
        return $center->spaces()->paginate(10);
    }
}
