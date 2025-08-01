<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run()
    {
        Banner::create([
            'name' => 'Slideshow 1',
            'link' => '#',
            'image' => 'slideshow1.jpg',
            'position' => 'slideshow',
            'description' => 'Slideshow 1 description',
            'sort_order' => 1,
            'status' => 1
        ]);

        Banner::create([
            'name' => 'Slideshow 2',
            'link' => '#',
            'image' => 'slideshow2.jpg',
            'position' => 'slideshow',
            'description' => 'Slideshow 2 description',
            'sort_order' => 2,
            'status' => 1
        ]);

        Banner::create([
            'name' => 'Banner 1',
            'link' => '#',
            'image' => 'banner1.jpg',
            'position' => 'banner',
            'description' => 'Banner 1 description',
            'sort_order' => 1,
            'status' => 1
        ]);
    }
}
