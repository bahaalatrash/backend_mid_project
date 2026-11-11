<?php

namespace App\Services;

use App\Http\Requests\EmployeeStoreRequest;
use App\Http\Requests\EmployeeUpdateRequest;
use App\Models\Employee;

class EmployeeService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function index()
    {
        return Employee::all();
    }
    public function store(EmployeeStoreRequest $request)
    {
        Employee::query()->create($request->validated());
    }
    public function update(EmployeeUpdateRequest $request)
    {
        Employee::query()->update($request->validated());
    }

    public function destroy(int $id)
    {
        Employee::find($id)->delete();
    }
}
