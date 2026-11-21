<?php

namespace App\Services;

use App\Http\Requests\EmployeeStoreRequest;
use App\Http\Requests\EmployeeUpdateRequest;
use App\Models\Employee;
use App\Models\User;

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
        return Employee::query()->with('user')->get();
    }
    public function store(EmployeeStoreRequest $request)
    {
        $user = User::query()->create($request->only('name', 'email', 'password', 'phone_number', 'address'));
        Employee::create([
            'user_id' => $user->id,
            'job_title' => $request->job_title,
            'hire_date' => $request->hire_date,
        ]);
    }
    public function update(int $id, EmployeeUpdateRequest $request)
    {
        Employee::query()->where('id', $id)->update($request->only('job_title', 'hire_date'));
        Employee::find($id)->user->update($request->only('name', 'email','phone_number','address'));
    }

    public function find(int $id)
    {
        return Employee::find($id);
    }
    public function destroy(int $id)
    {
        Employee::find($id)->delete();
    }
}
