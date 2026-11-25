<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('statuses')->insert([
            ['name' => 'Новая', 'color' => '#3B82F6'],
            ['name' => 'Подтверждена', 'color' => '#F59E0B'],
            ['name' => 'Выполнена', 'color' => '#10B981'],
            ['name' => 'Отменена', 'color' => '#EF4444'],
        ]);
    }
}
