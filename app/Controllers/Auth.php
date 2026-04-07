<?php

namespace App\Controllers;

use App\Models\UsersModel;

class Auth extends BaseController
{
    public function loginForm()
    {
        return view('accounts/login');
    }

    public function registerForm()
    {
        return view('accounts/register');
    }

    public function forget()
    {
        echo "Forget";
    }

    public function loginProcess()
    {
        $rules = [
            'phone'    => 'required|min_length[10]|numeric',
            'password' => 'required|min_length[3]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $usersModel = new UsersModel();

        $phone    = $this->request->getPost('phone');
        $password = $this->request->getPost('password');

        $user = $usersModel->where('phone', $phone)->first();

        if ($user && password_verify($password, $user['password'])) {

            session()->set([
                'user_id'   => $user['matricula'],
                'logged_in' => true
            ]);

            return redirect()->to('/dashboard');
        }

        return redirect()->back()
            ->withInput()
            ->with('errors', ['login' => 'Usuario o contraseña incorrectos']);
    }

    public function registerProcess()
    {
        $rules = [
            'phone'     => 'required|min_length[10]|numeric|is_unique[users.phone]',
            'cphone'    => 'required|matches[phone]',
            'name'      => 'required|alpha',
            'firstName' => 'required|alpha',
            'lastName'  => 'required|alpha',
            'password'  => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $usersModel = new UsersModel();

        $phone = $this->request->getPost('phone');

        $usersModel->insert([
            'matricula' => $phone,
            'name'      => strtoupper($this->request->getPost('name')),
            'firstname' => strtoupper($this->request->getPost('firstName')),
            'lastname'  => strtoupper($this->request->getPost('lastName')),
            'phone'     => $phone,
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'status'    => 1,
            'locked'    => 0
        ]);

        return redirect()->to('/login');
    }
}
