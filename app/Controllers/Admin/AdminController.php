<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UsersModel;

class AdminController extends BaseController
{
    public function index()
    {
        return view('Admin/index');
    }

    public function user()
    {
        $usersModel = new UsersModel();

        $data['users'] = $usersModel
            ->select('matricula, name, firstname, lastname, phone, status, locked, created_at, updated_at')
            ->findAll();

        return view('Admin/viewUsers', $data);
    }
}
