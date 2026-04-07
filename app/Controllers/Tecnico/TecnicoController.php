<?php

namespace App\Controllers\Tecnico;

use App\Controllers\BaseController;

class TecnicoController extends BaseController
{
    public function index()
    {
        return view('Tecnico/indexTecnico');
    }
}