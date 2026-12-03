<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Мойка',                 'slug' => 'myjka'],
            ['name' => 'Химчистка',             'slug' => 'himchistka'],
            ['name' => 'Полировка',             'slug' => 'polirovka'],
            ['name' => 'Дополнительные услуги', 'slug' => 'dopolnitelnye'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }
    }
}