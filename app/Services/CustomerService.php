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

    public function update(int $id, CustomerUpdateRequest $request)
    {
        Customer::find($id)->user->update($request->only('name', 'email','phone_number','address'));
    }

    public function find(int $id)
    {
        return Customer::find($id);
    }
    public function destroy(int $id)
    {
        Customer::find($id)->delete();
    }


   public function store (CustomerStoreRequest $request)
    {
        $user = User::query()->create($request->only('name', 'email', 'password', 'phone_number', 'address'));
        Customer::create([
            'user_id' => $user->id,
            'birth_date' => $request->birth_date,
            'gender' => $request->gender,
        ]);
    }

   }



