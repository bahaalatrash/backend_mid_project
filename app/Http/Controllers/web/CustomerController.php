<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerStoreRequest;
use App\Http\Requests\CustomerUpdateRequest;
use App\Models\Customer;
use App\Services\CustomerService;
use Illuminate\Http\Request;

class CustomerController extends Controller


{
    public function __construct(protected CustomerService $customer_service) {}


    public function index()
    {
        $customers = $this->customer_service->index();
        return view('customers.index', compact('customers'));
    }

    public function destroy(Customer $customer)
    {
        $this->customer_service->destroy($customer);
        return redirect()->route('customers.index');
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }   




    public function update(Customer $customer, CustomerUpdateRequest $request)
    {
        $this->customer_service->update($customer, $request);
        return redirect()->route('users.index');
    }


}
