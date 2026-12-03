<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@autospa.ru'],
            [
                'name'     => 'Администратор',
                'username' => 'admin',
                'email'    => 'admin@autospa.ru',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );
    }
}