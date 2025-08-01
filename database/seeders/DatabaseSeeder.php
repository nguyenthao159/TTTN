<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        DB::table('user')->insert([
            'username' => 'admin',
            'password' => Hash::make('123456'),
            'fullname' => 'Administrator',
            'email' => 'admin@gmail.com',
            'phone' => '0123456789',
            'address' => 'Thu Duc',
            'roles' => 'admin',
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Run other seeders
        $this->call([
            ConfigSeeder::class,
            SliderSeeder::class
        ]);
    }
}
