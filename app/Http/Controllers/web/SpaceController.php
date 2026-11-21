<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\SpaceStoreRequest;
use App\Http\Requests\SpaceUpdateRequest;
use App\Models\Center;
use App\Services\SpaceService;
use Illuminate\Http\Request;

class SpaceController extends Controller
{
    public function __construct(protected SpaceService $spaceService)
    {
        //
    }


    public function index()
    {
        $spaces = $this->spaceService->index();
         $centers = Center::all();
        return view('spaces.index', compact('spaces','centers'));
    }

    public function create()
    {
        return view('spaces.create');
    }
    public function store(SpaceStoreRequest $request)
    {
        $this->spaceService->store($request);
        return redirect()->route('spaces.index');
    }
    public function edit(int $id)
    {
        $space = $this->spaceService->find($id);
        return view('spaces.edit', compact('space'));
    }
    public function update(int $id, SpaceUpdateRequest $request)
    {
        $this->spaceService->update($id, $request);

        return redirect()->route('spaces.index');
    }

    public function destroy(int $id)
    {
        $this->spaceService->destroy($id);
        return redirect()->route('spaces.index');
    }



    public function spacesForCenter(int $centerId)
    {
        return $this->spaceService->spacesForCenter($centerId);
    }

    public function show(int $id)
    {
        $space = $this->spaceService->show($id);
        return view('spaces.show', compact('space'));
    }
    public function getSpacesByCenter(Request $request)
    {
        $spaces = $this->spaceService->getSpacesByCenter($request);
        return view('spaces.index', compact('spaces'));
    }



public function filter(string $center){
     $spaces = $this->spaceService->filter($center);
         $centers = Center::all();

        return view('spaces.index', compact('spaces','centers'));
}


}
