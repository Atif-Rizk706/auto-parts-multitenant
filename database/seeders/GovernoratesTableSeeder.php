<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Governorate;

class GovernoratesTableSeeder extends Seeder
{
    public function run(): void
    {
        $governorates = [
            ['name' => ['ar' => 'القاهرة', 'en' => 'Cairo']],
            ['name' => ['ar' => 'الجيزة', 'en' => 'Giza']],
            ['name' => ['ar' => 'الإسكندرية', 'en' => 'Alexandria']],
        ];

        foreach ($governorates as $governorate) {
            Governorate::create($governorate);
        }
    }
}