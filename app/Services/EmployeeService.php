<?php

namespace App\Services;

use App\Http\Requests\EmployeeStoreRequest;
use App\Http\Requests\EmployeeUpdateRequest;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Throwable;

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


        try {
            DB::beginTransaction();
            $user = User::query()->create($request->only('name', 'email', 'password', 'phone_number', 'address'));
            Employee::create([
                'user_id' => $user->id,
                'job_title' => $request->ob_title,
                'hire_date' => $request->hire_date,
            ]);
            DB::commit();
            return null;
        } catch (Throwable $th) {

             DB::rollBack();
             return $th;

        }
    }
    public function update(Employee $employee, EmployeeUpdateRequest $request)
    {
        $employee->user->update($request->only('name', 'email', 'phone_number', 'address'));

        $employee->update($request->only('job_title', 'hire_date'));
    }

    public function find(int $id)
    {
        return Employee::find($id);
    }
    public function destroy(Employee $employee)
    {
        User::where('id', $employee->user_id)->delete();

        $employee->delete();
    }
}
