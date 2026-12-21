<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('login', 'Conf2027')->first();
        if ($admin) {
            if ($admin->role !== 'admin') {
                throw new \RuntimeException('Логин Conf2027 занят. Используйте отдельную учебную базу.');
            }

            return;
        }

        $admin = new User;
        $admin->login = 'Conf2027';
        $admin->full_name = 'Администратор портала';
        $admin->phone = '8(000)000-00-00';
        $admin->email = 'conf2027@example.test';
        $admin->password = 'Demo77';
        $admin->role = 'admin';
        $admin->save();
    }
}
