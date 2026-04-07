<?php

namespace App\Controllers\Director;

use App\Controllers\BaseController;

class DirectorController extends BaseController
{
    public function index()
    {
        return view('Director/indexDirector');
    }
}