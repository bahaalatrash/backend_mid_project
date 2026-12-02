<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeStoreRequest;
use App\Http\Requests\EmployeeUpdateRequest;
use App\Models\Employee;
use App\Services\EmployeeService;

class EmployeeController extends Controller
{



    public function __construct(protected EmployeeService $employeeService) {}



    public function index()
    {
        $employees = $this->employeeService->index();
        return view('employees.index', compact('employees'));
    }
    public function destroy(Employee $employee)
    {
        $this->employeeService->destroy($employee);
        return redirect()->route('employees.index');
    }
    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }



    public function update(Employee $employee, EmployeeUpdateRequest $request)
    {
        $this->employeeService->update($employee, $request);
        return redirect()->route('users.index');
    }


    public function create()
    {
        return view('employees.create');
    }

    public function store(EmployeeStoreRequest $request)
    {


        $error = $this->employeeService->store($request);
        if (isset($error)) {
            return redirect()->route('users.index')->withErrors('error', $error->getMessage());
        }

        return redirect()->route('users.index');
    }
}
