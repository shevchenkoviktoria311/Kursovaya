<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Status;
use App\Models\Service;

class DatabaseSeeder extends Seeder
{
    public function run(): void
{
    // Вызываем ваши сидеры для статусов и услуг
    $this->call([
        StatusSeeder::class,
        ServiceSeeder::class,
    ]);

    // Создаем тестового пользователя (если его еще нет)
    \App\Models\User::factory()->create([
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);
}
}