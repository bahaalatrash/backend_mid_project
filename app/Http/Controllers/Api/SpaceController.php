<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SpaceService;
use Illuminate\Http\Request;

class SpaceController extends Controller
{
    public function __construct(protected SpaceService $spaceService) {}

    public function index(int $centerId)
    {
        $spaces = $this->spaceService->spacesByCenter($centerId);
        return $this->successResponse($spaces, "Spaces retrieved successfully", 200);
    }
    public function show(int $id)
    {
        $space = $this->spaceService->spaceDetails($id);
        return $this->successResponse($space, "Space retrieved successfully", 200);
    }
}
