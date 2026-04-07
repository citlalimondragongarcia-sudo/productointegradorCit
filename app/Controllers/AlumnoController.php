<?php

namespace App\Controllers;

class AlumnoController extends BaseController
{
    public function index()
    {
        return view('alumno/dashboard');
    }
}