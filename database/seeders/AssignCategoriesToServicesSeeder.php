<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;

class AssignCategoriesToServicesSeeder extends Seeder
{
    public function run(): void
    {
        // Соответствие: категория => ключевые слова в названии услуги
        $rules = [
            'moyka'      => ['мойка', 'Мойка', 'экспресс', 'кузов'],
            'polirovka'  => ['полировка', 'Полировка', 'фар', 'царапин'],
            'himchistka' => ['химчистка', 'Химчистка', 'салон', 'кожа'],
            'zashita'    => ['пленка', 'плёнка', 'броня', 'защита', 'антигравий'],
        ];

        foreach (Service::whereNull('category_id')->get() as $service) {
            foreach ($rules as $slug => $keywords) {
                foreach ($keywords as $kw) {
                    if (mb_stripos($service->name, $kw) !== false) {
                        $category = Category::where('slug', $slug)->first();
                        if ($category) {
                            $service->update(['category_id' => $category->id]);
                        }
                        break 2;
                    }
                }
            }
        }
    }
}