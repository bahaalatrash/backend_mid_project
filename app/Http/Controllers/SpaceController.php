<?php

namespace App\Http\Controllers;

use App\Services\SpaceService;
use Illuminate\Http\Request;

class SpaceController extends Controller
{
    public function __construct(protected SpaceService $spaceService) {}

    public function index(int $centerId)
    {
        $spaces = $this->spaceService->spacesForCenter($centerId);
        return $this->successResponse($spaces, "Spaces retrieved successfully", 200);
    }
    public function show(int $id)
    {
        $space = $this->spaceService->show($id);
        return $this->successResponse($space, "Space retrieved successfully", 200);
    }
}
