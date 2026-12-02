<?php

namespace App\Services;

use App\Http\Requests\CustomerStoreRequest;
use App\Http\Requests\CustomerUpdateRequest;
use App\Models\Customer;
use App\Models\User;

class CustomerService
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
        return Customer::query()->with('user')->get();
    }

    public function update(Customer $customer, CustomerUpdateRequest $request)
    {
        $customer->user->update($request->only('name', 'email', 'phone_number', 'address'));
        $customer->update($request->only('gender', 'birth_date'));
    }

    // public function find(int $id)
    // {
    //     return Customer::find($id);
    // }

    public function destroy($customer)
    {   User::where('id',$customer->user_id)->delete();
        //$customer->delete();
    }


    // public function store(CustomerStoreRequest $request)
    // {
    //     $user = User::query()->create($request->only('name', 'email', 'password', 'phone_number', 'address'));
    //     Customer::create([
    //         'user_id' => $user->id,
    //         'birth_date' => $request->birth_date,
    //         'gender' => $request->gender,
    //     ]);
    // }
}
