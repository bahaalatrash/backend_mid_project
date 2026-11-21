<?php

namespace Database\Seeders;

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
            'email' => 'admin@gmail.com',
            'password' => 'adminadmin',
            'type' => 'superadmin',
            'email_verified_at' => now(),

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
