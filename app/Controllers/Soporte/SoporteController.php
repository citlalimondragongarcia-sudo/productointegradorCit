<?php

namespace App\Controllers\Soporte;

use App\Controllers\BaseController;

class SoporteController extends BaseController
{
    public function index()
    {
        return view('Soporte/indexSoporte');
    }
}