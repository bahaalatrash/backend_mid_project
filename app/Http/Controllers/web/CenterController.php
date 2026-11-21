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
    public function edit(int $id)
    {
        $center = $this->centerService->find($id);
        return view('centers.edit', compact('center'));
    }



    public function update(int $id, CenterUpdateRequest $request)
    {
        $this->centerService->update($id, $request);
        return redirect()->route('centers.index');
    }
    public function destroy(int $id)
    {
        $this->centerService->destroy($id);
        return redirect()->route('centers.index');
    }


    public function show(int $id)
    {
        $center = $this->centerService->show($id);
        return view('centers.show', compact('center'));
    }

}
