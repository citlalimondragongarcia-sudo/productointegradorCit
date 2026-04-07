<?php

namespace App\Models;

use CodeIgniter\Model;

class MensajesModel extends Model
{
    protected $table      = 'mensajes';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'matricula_alumno', 
        'nombre_profesor', 
        'materia', 
        'mensaje', 
        'fecha'
    ];

    protected $useTimestamps = false; 
}