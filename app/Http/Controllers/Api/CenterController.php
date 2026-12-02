<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Center;
use App\Services\CenterService;
use Illuminate\Http\Request;

class CenterController extends Controller
{

    //done
    public function __construct(protected CenterService $centerService) {}
    public function activeCenters()
    {
        $centers =   $this->centerService->ActiveCenters();
        return $this->successResponse($centers, "Centers retrieved successfully", 200);
    }
    public function show(Center $center)
    {

        $center =  $this->centerService->show($center);
        return $this->successResponse($center, "Center retrieved successfully", 200);
    }
}
