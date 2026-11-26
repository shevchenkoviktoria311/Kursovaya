<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create(['name' => 'Мойка', 'slug' => 'myjka']);
        Category::create(['name' => 'Химчистка', 'slug' => 'himchistka']);
        Category::create(['name' => 'Полировка', 'slug' => 'polirovka']);
        Category::create(['name' => 'Дополнительные услуги', 'slug' => 'dopolnitelnye']);
    }
}