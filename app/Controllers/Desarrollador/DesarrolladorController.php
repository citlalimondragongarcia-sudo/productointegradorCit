<?php

namespace App\Controllers\Desarrollador;

use App\Controllers\BaseController;

class DesarrolladorController extends BaseController
{
    public function index()
    {
        return view('Desarrollador/indexDesarrollador');
    }
}