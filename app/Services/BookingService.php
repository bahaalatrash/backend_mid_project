<?php

namespace App\Services;

use App\Http\Requests\BookingStoreRequest;
use App\Http\Requests\BookingUpdateStatusRequest;
use App\Models\Booking;
use App\Models\Center;
use App\Models\Space;
use Carbon\Carbon;
use Laravel\Mcp\Request;

class BookingService
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    public function index()
    {
        return Booking::query()->with('customer')->get();
    }



    public function  store(BookingStoreRequest $request)
    {


        return  Booking::query()->create([
            "customer_id" => $request->customer_id,
            "space_id" => $request->space_id,
            "booking_date" => $request->booking_date,
            "start_time" => $request->start_time,
            "end_time" => $request->end_time,
            "people_number" => $request->people_number,
            "total_price" => $this->bookingPricing($request->start_time, $request->end_time, $request->space_id),
            'status' => 'pending',
        ]);
    }





    public function customerBookings(int $customerId)
    {
        return Booking::where('customer_id', $customerId)->get();
    }

    public function show(int $id)
    {
        return Booking::query()->where('id', $id)->with('customer', 'space')->first();
    }

    public function destroy(int $id)
    {
        Booking::find($id)->delete();
    }



    // public function updateStatus(int $id, string $status)
    // {
    //     $booking = Booking::find($id);



    //     $booking->update(
    //         ['status' => $status]
    //     );

    //     return null;
    // }


  public function updateStatus( $booking, $request)
    {

        $booking->update(
            ['status' => $request->status]
        );

    }



    public function filterByStatus(string $status)
    {
        return Booking::query()->where('status', $status)->get();
    }



    public function bookingPricing($start, $end, $space)
    {

        $hourlyPrice = Space::find($space)->hourly_price;
        $start = Carbon::createFromFormat('H:i', $start);
        $end = Carbon::createFromFormat('H:i', $end);
        $diffrentInMin = $start->diffInMinutes($end);
        $total_price = $diffrentInMin * ($hourlyPrice / 60);

        return round($total_price, 2);
    }
}
