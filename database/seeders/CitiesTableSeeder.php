<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;

class CitiesTableSeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            ['name' => ['ar' => 'مدينة نصر', 'en' => 'Nasr City'], 'governorate_id' => 1],
            ['name' => ['ar' => 'المعادي', 'en' => 'Maadi'], 'governorate_id' => 1],
            ['name' => ['ar' => '6 أكتوبر', 'en' => '6th of October'], 'governorate_id' => 2],
            ['name' => ['ar' => 'الدقي', 'en' => 'Dokki'], 'governorate_id' => 2],
            ['name' => ['ar' => 'المنتزه', 'en' => 'Montaza'], 'governorate_id' => 3],
        ];

        foreach ($cities as $city) {
            City::create($city);
        }
    }
}