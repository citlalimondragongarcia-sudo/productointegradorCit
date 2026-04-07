<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEnrollmentsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_enrollment' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],

            'student_id' => [
                'type'       => 'CHAR',
                'constraint' => 10,
            ],

            'teacher_id' => [
                'type'       => 'CHAR',
                'constraint' => 10,
            ],

            'id_group' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            'id_subject' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            'enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
        ]);

    
        $this->forge->addKey('id_enrollment', true);

    
        $this->forge->addKey('student_id');
        $this->forge->addKey('teacher_id');
        $this->forge->addKey('id_group');
        $this->forge->addKey('id_subject');

       
        $this->forge->addForeignKey('student_id', 'users', 'matricula', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('teacher_id', 'users', 'matricula', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_group', 'groups', 'id_group', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_subject', 'subjects', 'id_subject', 'CASCADE', 'CASCADE');

        $this->forge->createTable('enrollments');
    }

    public function down()
    {
        $this->forge->dropTable('enrollments', true);
    }
}
