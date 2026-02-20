<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            'Cairo' => ['Nasr City', 'Heliopolis', 'Maadi', 'New Cairo'],
            'Giza' => ['Dokki', 'Mohandeseen', 'Agouza', '6th of October'],
            'Alexandria' => ['San Stefano', 'Sidi Bishr', 'Smouha', 'Montaza']
        ];
        
        foreach ($locations as $gov => $cities) {
            $governorate = \App\Models\Governorate::create(['name' => $gov]);
            foreach ($cities as $cityName) {
                \App\Models\City::create([
                    'governorate_id' => $governorate->id,
                    'name' => $cityName
                ]);
            }
        }
    }
}
