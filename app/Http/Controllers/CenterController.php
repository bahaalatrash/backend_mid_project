<?php

namespace App\Http\Controllers;

use App\Services\CenterService;
use Illuminate\Http\Request;

class CenterController extends Controller
{
    public function __construct(protected CenterService $centerService) {}
    public function index()
    {
        $centers =   $this->centerService->index();
        return $this->successResponse($centers, "Centers retrieved successfully",200);
    }
    public function show(int $id)
    {

    $center =  $this->centerService->show($id);
    return $this->successResponse($center, "Center retrieved successfully",200);
    }
}
