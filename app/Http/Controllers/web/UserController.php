<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\User;
use App\Services\CustomerService;
use App\Services\EmployeeService;
use Illuminate\Http\Request;

class UserController extends Controller
{

    public function __construct(
        protected EmployeeService $employeeService,
        protected CustomerService $customerService
    ) {}



    public function index()
    {
        $users =  User::latest()->paginate(10);
        return view('users.index', compact('users'));
    }



    public function filterByType(string $user)
    {
        $users =  User::query()->where('type', $user)->get();
        return view('users.index', compact('users'));
    }



    public function edit(User $user)
    {

        $type = $user->type;

        if ($user->type === 'superadmin') {
            return redirect()->route('users.index')->with('error', 'You cannot edit a superadmin user!');
        }


        if ($type === 'customer') {
            $customer = $this->customerService->find($user->customer->id);
            return view('customers.edit', compact('customer'));
        } else {
            $employee = $this->employeeService->find($user->employee->id);

            return view('employees.edit', compact('employee'));
        }
    }

    public function destroy(User $user)
    {

        /////////////addd alert
        if ($user->type === 'superadmin') {
            return redirect()->route('users.index')->with('error', 'You cannot delete a superadmin user!');
        }

        $user->delete();
        return redirect()->route('users.index');
    }
}
