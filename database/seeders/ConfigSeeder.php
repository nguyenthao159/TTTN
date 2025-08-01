<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfigSeeder extends Seeder
{
    public function run()
    {
        DB::table('cdw1_config')->insert([
            'site_name' => 'Thu Thảo Shop',
            'phone' => '0987654321',
            'email' => 'thuthao@gmail.com',
            'address' => '123 Nguyễn Văn Linh, Quận 7, TP.HCM',
            'logo' => 'logo.png',
            'favicon' => 'favicon.ico',
            'meta_desc' => 'Thu Thảo Shop - Chuyên cung cấp các sản phẩm thời trang nam nữ chất lượng cao',
            'meta_keyword' => 'thời trang, thời trang nam, thời trang nữ, thời trang cao cấp',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
