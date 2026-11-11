<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\SpaceStoreRequest;
use App\Http\Requests\SpaceUpdateRequest;
use App\Services\SpaceService;
use Illuminate\Http\Request;

class SpaceController extends Controller
{
    public function __construct(protected SpaceService $spaceService)
    {
        //
    }

    public function store(int $centerId, SpaceStoreRequest $request)
    {
        return $this->spaceService->store($centerId, $request);
    }
    public function update(int $centerId, SpaceUpdateRequest $request)
    {

        return $this->spaceService->update($centerId, $request);
    }

    public function destroy(int $id)
    {
        return $this->spaceService->destroy($id);
    }
    
    public function index()
    {
        return $this->spaceService->index();
    }

    public function spacesForCenter(int $centerId)
    {
        return $this->spaceService->spacesForCenter($centerId);
    }

    public function show(int $id)
    {
        return $this->spaceService->show($id);
    }
}
