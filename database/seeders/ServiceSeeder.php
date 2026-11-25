<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::create([
            'name' => 'Мойка кузова',
            'description' => 'Комплексная мойка кузова с использованием профессиональных шампуней.',
            'price' => 500,
            'duration' => 30,
            'is_active' => true,
        ]);

        Service::create([
            'name' => 'Химчистка салона',
            'description' => 'Глубокая очистка всех поверхностей салона автомобиля.',
            'price' => 2500,
            'duration' => 120,
            'is_active' => true,
        ]);

        Service::create([
            'name' => 'Полировка кузова',
            'description' => 'Восстановление блеска и защита лакокрасочного покрытия.',
            'price' => 4000,
            'duration' => 180,
            'is_active' => true,
        ]);
    }
}
