<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Center;
use App\Models\Space;
use App\Services\SpaceService;
use Illuminate\Http\Request;

class SpaceController extends Controller
{
    public function __construct(protected SpaceService $spaceService) {}

    // public function spacesForCenter(Center $center)
    // {
    //     $spaces = $this->spaceService->getspacesByCenter($cneterName);
    //     return $this->successResponse($spaces, "Spaces retrieved successfully", 200);
    // }

    public function centerSpaces(Center $center)
    {
        $spaces = $this->spaceService->filter($center);
        return $this->successResponse($spaces, "Space retrieved successfully", 200);
    }

    public function show(Space $space)
    {
        $space = $this->spaceService->show($space);
        return $this->successResponse($space, "Space retrieved successfully", 200);
    }
}
