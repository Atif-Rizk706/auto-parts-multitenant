<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
                  GovernoratesTableSeeder::class,
                CitiesTableSeeder::class,
                BrandsTableSeeder::cla          CarCategoriesTableSeeder::class,

                 ModelsTableSeeder::class,
            UsersTableSeeder::class,
        ]);
    }
}