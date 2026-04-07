<?php

namespace App\Controllers\Gerente;

use App\Controllers\BaseController;

class GerenteController extends BaseController
{
    public function index()
    {
        return view('Gerente/indexGerente');
    }
}