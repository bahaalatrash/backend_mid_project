<?php

namespace App\Http\Controllers\web;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\BookingUpdateStatusRequest;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{

    public function __construct(protected BookingService $bookingService) {}

    public function index()
    {
        $bookings = $this->bookingService->index();
        $statuses = BookingStatus::cases();
        return view('bookings.index', compact('bookings','statuses'));
    }


    public function show(Booking  $booking)
    {
        $booking = $this->bookingService->show($booking);
        return view('bookings.show', compact('booking'));
    }

    public function destroy(int $id)
    {
        $this->bookingService->destroy($id);
        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully');
    }


    public function edit(int $id)
    {
        $booking = $this->bookingService->show($id);
        return view('bookings.edit', compact('booking'));
    }




    public function filter(string  $status)
    {
        $bookings =  $this->bookingService->filterByStatus($status);
        $statuses = BookingStatus::cases();

        return view('bookings.index', compact('bookings','statuses'));
    }



  public function updateStatus ( Booking $booking  ,BookingUpdateStatusRequest $request){

   $this->bookingService->updateStatus($booking,$request);

   return redirect()->route('bookings.index');
  }

    // public function updateStatus(int $id, string $status)
    // {
    //     $error = $this->bookingService->updateStatus($id, $status);
    //     $statuses = BookingStatus::cases();

    //     if ($error) {
    //         $bookings = $this->bookingService->index();
    //         return view('bookings.index', compact('bookings', 'error','statuses'));
    //     }
    //     return redirect()->route('bookings.index','statuses');
    // }
}
