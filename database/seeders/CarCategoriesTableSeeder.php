<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CarCategory;

class CarCategoriesTableSeeder extends Seeder
{
    public function run(): void
    {
        $carCategories = [
            ['name' => ['ar' => 'سيدان', 'en' => 'Sedan']],
            ['name' => ['ar' => 'هاتشباك', 'en' => 'Hatchback']],
            ['name' => ['ar' => 'دفع رباعي', 'en' => 'SUV']],
        ];

        foreach ($carCategories as $category) {
            CarCategory::create($category);
        }
    }
}