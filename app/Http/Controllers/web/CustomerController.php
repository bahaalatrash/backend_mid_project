<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerStoreRequest;
use App\Http\Requests\CustomerUpdateRequest;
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
    public function destroy(int $id)
    {
        $this->customer_service->destroy($id);
        return redirect()->route('customers.index');
    }
    public function edit(int $id)
    {
        $customer = $this->customer_service->find($id);
        return view('customers.edit', compact('customer'));
    }




    public function update(int $id, CustomerUpdateRequest $request)
    {
        $this->customer_service->update($id, $request);
        return redirect()->route('customers.index');
    }



    public function create()
    {
        return view('customers.create');
    }

    public function store(CustomerStoreRequest $request)
    {
        $this->customer_service->store($request);
        return redirect()->route('customers.index');
    }
}
