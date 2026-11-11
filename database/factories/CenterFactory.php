<?php

namespace Database\Factories;

use App\Models\Center;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Center>
 */
class CenterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "name"=>fake()->company(),
            "description"=>fake()->sentence(),
            "address"=>fake()->address(),
            "city"=>fake()->city(),
            "country"=>fake()->country(),
            "latitude"=>fake()->latitude(),
            "longitude"=>fake()->longitude(),
            "contact_number"=>fake()->phoneNumber(),
            "status"=>fake()->randomElement(['active', 'inactive']),
        ];
    }
}
