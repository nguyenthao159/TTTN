<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('user')->insert([
            'username'   => 'admin',
            'password'   => Hash::make('123456'),
            'fullname'   => 'Administrator',
            'gender'     => 'femaile',
            'thumbnail'  => 'admin.png',
            'email'      => 'admin@gmail.com',
            'phone'      => '0123456789',
            'address'    => 'Thu Duc',
            'roles'      => 'admin',
            'created_by' => 0,
            'status'     => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
