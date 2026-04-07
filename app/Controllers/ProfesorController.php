<?php

namespace App\Controllers;

class ProfesorController extends BaseController
{
    public function index()
    {
        return view('profesor/dashboard');
    }
}