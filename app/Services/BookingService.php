<?php

namespace App\Services;

use App\Http\Requests\BookingStoreRequest;
use App\Models\Booking;

class BookingService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }


    public function  store ( BookingStoreRequest $request)
    {
        Booking::query()->create($request->validated());
    }

public function indexByCustomer(int $customerId){
        return Booking::where('customer_id', $customerId)->get();
    }

    public function show(int $id){
        return Booking::find($id);
    }

    public function destroy(int $id)
    {
        Booking::find($id)->delete();
    }



}
