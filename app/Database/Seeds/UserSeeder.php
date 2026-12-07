<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;

class UserSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();

        $users = [
            [
                'nama'     => 'Admin Kos',
                'email'    => 'admin@kos.com',
                'password' => 'admin12345',
                'role'     => 'admin',
            ],
            [
                'nama'     => 'Budi Santoso',
                'email'    => 'budi@kos.com',
                'password' => 'penghuni123',
                'role'     => 'penghuni',
            ],
            [
                'nama'     => 'Sari Dewi',
                'email'    => 'sari@kos.com',
                'password' => 'penghuni123',
                'role'     => 'penghuni',
            ],
        ];

        foreach ($users as $user) {
            $userModel->insert($user);
        }
    }
}
