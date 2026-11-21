<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeStoreRequest;
use App\Http\Requests\EmployeeUpdateRequest;
use App\Services\EmployeeService;

class EmployeeController extends Controller
{



    public function __construct(protected EmployeeService $employeeService) {}



    public function index()
    {
        $employees = $this->employeeService->index();
        return view('employees.index', compact('employees'));
    }
    public function destroy(int $id)
    {
        $this->employeeService->destroy($id);
        return redirect()->route('employees.index');
    }
    public function edit(int $id)
    {
        $employee = $this->employeeService->find($id);
        return view('employees.edit', compact('employee'));
    }



    public function update(int $id, EmployeeUpdateRequest $request)
    {
        $this->employeeService->update($id, $request);
        return redirect()->route('employees.index');
    }


    public function create()
    {
        return view('employees.create');
    }

    public function store(EmployeeStoreRequest $request)
    {
        $this->employeeService->store($request);
        return redirect()->route('employees.index');
    }
}
