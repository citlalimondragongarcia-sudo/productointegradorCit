<?php

namespace App\Controllers\Analista;

use App\Controllers\BaseController;


class AnalistaController extends BaseController
{
    public function index()
    {
        return view('Analista/indexAnalista');
    }


}