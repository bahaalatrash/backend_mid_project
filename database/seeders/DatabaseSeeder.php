<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {


        User::create([
            'name' => 'SuperAdmin',
            'email' => 'admin@gmail',
            'password' => 'adminadmin',
            'type' => 'superadmin',
            'phone_number' => '------',
            'address' => '------',
            'email_verified_at' => now(),

        ]);

        $employeeUser = User::factory()->create([
            'name' => 'employee',
            'email' => 'employee@gmail',
            'password' => 'employee',
            'type' => 'employee',
            'phone_number' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'email_verified_at' => now(),
        ]);

        Employee::create([
            'user_id' => $employeeUser->id,
            'job_title' => fake()->jobTitle(),
            'hire_date' => fake()->date(),
        ]);


        $customerUser = User::factory()->create([
            'name' => 'customer',
            'email' => 'customer@gmail',
            'password' => 'customer',
            'type' => 'customer',
            'phone_number' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'email_verified_at' => now(),
        ]);

        Customer::create([

            'user_id' => $customerUser->id,
            'gender' => fake()->randomElement(['male', 'female']),
            'birth_date' => fake()->date()

        ]);




        $this->call([
            CustomerSeeder::class,
            EmployeeSeeder::class,
            CenterSeeder::class,
            SpaceSeeder::class,
            BookingSeeder::class,

        ]);
    }
}
