<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Мойка',
            'Химчистка',
            'Полировка',
            'Дополнительные услуги',
            'Защита',
        ];

        foreach ($categories as $name) {
            // firstOrCreate — если такая категория уже есть, НЕ создаёт дубликат
            Category::firstOrCreate(['name' => $name]);
        }
    }
}