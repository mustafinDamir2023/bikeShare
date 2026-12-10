<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['slug' => 'client',   'name' => 'Клиент'],
            ['slug' => 'mechanic', 'name' => 'Механик'],
            ['slug' => 'admin',    'name' => 'Администратор'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
