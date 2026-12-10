<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $clientRole = Role::where('slug', 'client')->first();
        $mechanicRole = Role::where('slug', 'mechanic')->first();
        $adminRole = Role::where('slug', 'admin')->first();

        $users = [
            [
                'email' => 'client@example.com',
                'phone' => '+79001111111',
                'password_hash' => Hash::make('password'),
                'first_name' => 'Иван',
                'last_name' => 'Петров',
                'role_id' => $clientRole->id,
                'status' => 'active',
            ],
            [
                'email' => 'mechanic@example.com',
                'phone' => '+79002222222',
                'password_hash' => Hash::make('password'),
                'first_name' => 'Сергей',
                'last_name' => 'Сидоров',
                'role_id' => $mechanicRole->id,
                'status' => 'active',
            ],
            [
                'email' => 'admin@example.com',
                'phone' => '+79003333333',
                'password_hash' => Hash::make('password'),
                'first_name' => 'Админ',
                'last_name' => 'Главный',
                'role_id' => $adminRole->id,
                'status' => 'active',
            ],
        ];

        foreach ($users as $userData) {
            // ✅ Безопасно для повторного запуска
            User::updateOrCreate(
                ['email' => $userData['email']], // ищем по email
                $userData // обновляем/создаем с этими данными
            );
        }
    }
}
