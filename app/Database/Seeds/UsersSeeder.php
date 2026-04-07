<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'matricula' => '1234567890',
                'name'      => 'JUAN',
                'firstname' => 'PEREZ',
                'lastname'  => 'LOPEZ',
                'gender'    => 'M',
                'phone'     => '1234567890',
                'password'  => password_hash('123456', PASSWORD_DEFAULT),
                'status'    => 1,
                'locked'    => 0
            ],
            [
                'matricula' => '0987654321',
                'name'      => 'MARIA',
                'firstname' => 'GOMEZ',
                'lastname'  => 'HERNANDEZ',
                'gender'    => 'F',
                'phone'     => '0987654321',
                'password'  => password_hash('123456', PASSWORD_DEFAULT),
                'status'    => 1,
                'locked'    => 0
            ]
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
