<?php

namespace App\Models;

use CodeIgniter\Model;

class PersonsModel extends Model
{
    protected $table = 'persons'; // ✅ CORRECTO
    protected $primaryKey = 'pk_phone';

    protected $allowedFields = [
        'pk_phone',
        'person',
        'first_name',
        'last_name',
        'gender',
        'birthday'
    ];

    protected $useTimestamps = true;
}
