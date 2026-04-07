<?php

namespace App\Controllers;

class Admin extends BaseController
{

    public function index()
    {
        //session()->set('role', 'admin');
        return view('admin/dashboard');
    }

    public function dashboardForm()
    {
        //session()->set('role', 'admin');
        //echo "DashboardAdmin";
    }
}
