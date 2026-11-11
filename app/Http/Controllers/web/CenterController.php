<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Http\Requests\CenterStoreRequest;
use App\Http\Requests\CenterUpdateRequest;
use App\Services\CenterService;
use Illuminate\Http\Request;

class CenterController extends Controller
{
    public function __construct(protected CenterService $centerService) {}


    public function store(CenterStoreRequest $request)
    {
        $this->centerService->store($request);
    }
       public function update(CenterUpdateRequest $request)
    {
        $this->centerService->update($request);
    }
   public function destroy(int $id)
    {
        $this->centerService->destroy($id);
    }
    public function index (){
       $centers =  $this->centerService->index();
    }

    public function show(int $id){
        $center = $this->centerService->show($id);
    }


}
