<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateUserLevelsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_user_level' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true
            ],
            'matricula' => [
                'type'       => 'CHAR',
                'constraint' => 10
            ],
            'id_level' => [
                'type'     => 'INT',
                'constraint' => 11,
                'unsigned' => true
            ],
            'assigned_at' => [
                'type' => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ]
        ]);

        $this->forge->addKey('id_user_level', true);

        $this->forge->addForeignKey('matricula', 'users', 'matricula', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_level', 'levels', 'id_level', 'CASCADE', 'CASCADE');

        $this->forge->createTable('user_levels');
    }

    public function down()
    {
        $this->forge->dropTable('user_levels', true);
    }
}
