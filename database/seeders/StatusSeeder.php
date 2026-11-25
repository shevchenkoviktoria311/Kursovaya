<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder; // <-- ВАЖНО: Без этой строки будет ошибка
use App\Models\Status;
use Illuminate\Support\Facades\DB; // Если используете DB, оставьте

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Status::create(['name' => 'Новая']);
        Status::create(['name' => 'Подтверждена']);
        Status::create(['name' => 'Выполнена']);
        Status::create(['name' => 'Отменена']);
    }
}