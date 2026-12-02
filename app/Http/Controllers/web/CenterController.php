<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Http\Requests\CenterStoreRequest;
use App\Http\Requests\CenterUpdateRequest;
use App\Models\Center;
use App\Services\CenterService;
use Illuminate\Http\Request;

class CenterController extends Controller
{

    ///done
    public function __construct(protected CenterService $centerService) {}

    public function index()
    {
        $centers =  $this->centerService->index();
        return view('centers.index', compact('centers'));
    }
    public function create()
    {
        return view('centers.create');
    }

    public function store(CenterStoreRequest $request)
    {
        $this->centerService->store($request);
        return redirect()->route('centers.index');
    }


    public function edit(Center $center)
    {

        return view('centers.edit', compact('center'));
    }



    public function update(Center $center, CenterUpdateRequest $request)
    {
        $this->centerService->update($center, $request);
        return redirect()->route('centers.index');
    }

    public function destroy(Center $center)
    {
        $this->centerService->destroy($center);
        return redirect()->route('centers.index');
    }


    public function show(Center $center)
    {
        $center = $this->centerService->show($center);
        return view('centers.show', compact('center'));
    }
}
