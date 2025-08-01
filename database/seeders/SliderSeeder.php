<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SliderSeeder extends Seeder
{
    public function run()
    {
        DB::table('slider')->insert([
            [
                'name' => 'Slider 1',
                'link' => '#',
                'thumbnail' => 'slider1.jpg',
                'position' => 'slideshow',
                'description' => 'Slider 1 description',
                'sort_order' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Slider 2',
                'link' => '#',
                'thumbnail' => 'slider2.jpg',
                'position' => 'slideshow',
                'description' => 'Slider 2 description',
                'sort_order' => 2,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Slider 3',
                'link' => '#',
                'thumbnail' => 'slider3.jpg',
                'position' => 'slideshow',
                'description' => 'Slider 3 description',
                'sort_order' => 3,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
