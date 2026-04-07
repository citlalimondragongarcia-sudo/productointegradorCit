<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LevelsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['name' => 'ADMIN'],
            ['name' => 'MANAGER'],
            ['name' => 'USER'],
            ['name' => 'GUEST'],
            ['name' => 'ANALISTA'],
            ['name' => 'DESARROLLADOR'],
            ['name' => 'SOPORTE'],
            ['name' => 'TECNICO'],
            ['name' => 'DIRECTOR'],
            ['name' => 'GERENTE'],
            ['name' => 'ADMINISTRATIVO'],
            ['name' => 'PROFESOR'],
            ['name' => 'ALUMNO'],
        ];

        $this->db->table('levels')->insertBatch($data);
    }
}
