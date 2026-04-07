<?php

namespace App\Models;

use CodeIgniter\Model;

class UsersModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'matricula';

    // IMPORTANTE: Como la matrícula es CHAR, añadimos esto:
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'matricula',
        'name',
        'firstname',
        'lastname',
        'gender',
        'phone',
        'role',
        'password',
        'status',
        'locked'
    ];

    // Habilitar el manejo automático de fechas
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}