<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Space;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "customer_id"=>Customer::factory(),
            "space_id"=>Space::factory(),
            "booking_date"=>fake()->date(),
            "start_time"=>fake()->time(),
            "end_time"=>fake()->time(),
            "people_number"=>fake()->numberBetween(1, 10),
            "total_price"=>fake()->randomFloat(2, 10, 100),
            "status"=>fake()->randomElement(['pending', 'confirmed', 'cancelled','rejected']),
            ];
    }
}
