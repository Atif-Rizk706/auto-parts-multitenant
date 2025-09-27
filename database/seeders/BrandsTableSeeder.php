<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandsTableSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => ['ar' => 'تويوتا', 'en' => 'Toyota']],
            ['name' => ['ar' => 'هوندا', 'en' => 'Honda']],
            ['name' => ['ar' => 'فورد', 'en' => 'Ford']],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }
    }
}