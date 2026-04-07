<?php

namespace App\Controllers\Guest;

use App\Controllers\BaseController;

class GuestController extends BaseController
{
    public function index()
    {
        return view('Guest/indexGuest');
    }
}