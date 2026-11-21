<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Center;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Space;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard (){

   $counts = [

        'centers' => Center::count(),
        'spaces' => Space::count(),
        'employees' => Employee::count(),
        'customers' => Customer::count(),
        'pending_bookings' => Booking::where('status', 'pending')->count(),
        'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
        'canceled_bookings' => Booking::where('status', 'canceled')->count(),
        'rejected_bookings' => Booking::where('status', 'rejected')->count(),
   ];
        return view('dashboard',compact('counts'));
    }




    public function dash (){

   $counts = [

        'centers' => Center::count(),
        'spaces' => Space::count(),
        'employees' => Employee::count(),
        'customers' => Customer::count(),
        'pending_bookings' => Booking::where('status', 'pending')->count(),
        'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
        'canceled_bookings' => Booking::where('status', 'canceled')->count(),
        'rejected_bookings' => Booking::where('status', 'rejected')->count(),
   ];
        return view('dash',compact('counts'));
    }


}
