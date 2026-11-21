<?php

namespace Database\Factories;

use App\Models\Center;
use App\Models\Space;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Space>
 */
class SpaceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "name"=>fake()->word(),
            "description"=>fake()->sentence(),
            "type"=>fake()->randomElement(['indoor', 'outdoor']),
            "center_id"=>Center::inRandomOrder()->first()->id,
            "maximum_capacity"=>fake()->numberBetween(10, 100),
            "hourly_price"=>fake()->randomFloat(2, 10, 100),
            "status"=>fake()->randomElement(['available', 'Maintenance']),
        ];
    }
}
