<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingStoreRequest;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(protected BookingService $bookingService) {}



    public function store(BookingStoreRequest $request)
    {
        return $this->bookingService->store($request);
    }

    public function indexByCustomer(int $customerId)
    {
        return $this->bookingService->indexByCustomer($customerId);
    }

    public function show(int $id)
    {
        return $this->bookingService->show($id);
    }

    public function destroy(int $id)
    {
        return $this->bookingService->destroy($id);
    }
}
