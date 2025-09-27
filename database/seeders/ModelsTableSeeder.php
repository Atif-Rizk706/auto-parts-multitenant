<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Model;

class ModelsTableSeeder extends Seeder
{
    public function run(): void
    {
        $models = [
            ['name' => ['ar' => 'كورولا', 'en' => 'Corolla'], 'brand_id' => 1, 'year' => 2015, "car_category_id" => rand(1, 3)],
            ['name' => ['ar' => 'كامري', 'en' => 'Camry'], 'brand_id' => 1, 'year' => 2015, "car_category_id" => rand(1, 3)],
            ['name' => ['ar' => 'سيفيك', 'en' => 'Civic'], 'brand_id' => 2, 'year' => 2015, "car_category_id" => rand(1, 3)],
            ['name' => ['ar' => 'أكورد', 'en' => 'Accord'], 'brand_id' => 2, 'year' => 2015, "car_category_id" => rand(1, 3)],
            ['name' => ['ar' => 'فوكس', 'en' => 'Focus'], 'brand_id' => 3, 'year' => 2015, "car_category_id" => rand(1, 3)],
        ];

        foreach ($models as $model) {
            Model::create($model);
        }
    }
}