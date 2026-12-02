<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingStoreRequest;
use App\Http\Requests\BookingUpdateStatusRequest;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(protected BookingService $bookingService) {}



    public function store(BookingStoreRequest $request)
    {
        $booking = $this->bookingService->store($request);
        return $this->successResponse($booking, 'booking done successfully', 200);
    }


    public function customerBookings()
    {
        return $this->bookingService->customerBookings();
    }

    public function show(Booking  $booking)
    {
        return $this->bookingService->show($booking);
    }

    // public function cancel(int $id)
    // {
    //     $error = $this->bookingService->updateStatus($id, 'cancelled');
    //     if ($error) {
    //         return $this->errorResponse($error, 400);
    //     }
    //     return $this->successResponse(null, "Booking cancelled successfully", 200);
    // }



    public function cancel(Booking $booking, BookingUpdateStatusRequest $request)
    {

        if (auth()->user()->customer->id === $booking->customer_id) {
            $this->bookingService->updateStatus($booking, $request);
            return $this->successResponse(null, "Booking cancelled successfully", 200);
        }

        return $this->errorResponse('not allowed', 403);
    }
}
