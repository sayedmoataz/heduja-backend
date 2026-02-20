<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $banners = [
            ['image' => 'storage/banners/banner1.jpg', 'link' => 'https://example.com/promo1'],
            ['image' => 'storage/banners/banner2.jpg', 'link' => null],
        ];
        foreach ($banners as $banner) {
            \App\Models\Banner::create($banner);
        }
    }
}
