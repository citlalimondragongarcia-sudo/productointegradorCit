<?php

namespace App\Controllers;

use App\Models\UsersModel;

class AuthController extends BaseController
{
    // Muestra el formulario de Login
    public function Login()
    {
        return view('Authentification/LoginView');
    }

    // Procesa el inicio de sesión
    public function loginProcess()
    {
        $rules = [
            'phone'    => 'required|min_length[10]|numeric',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $usersModel = new UsersModel();
        $phone    = $this->request->getPost('phone');
        $password = $this->request->getPost('password');

        $user = $usersModel->where('phone', $phone)->first();

        if ($user && password_verify($password, $user['password'])) {
            // Guardamos los datos en la sesión, incluyendo el NOMBRE REAL para Telegram
            session()->set([
                'user_id'         => $user['matricula'],
                'nombre_profesor' => $user['name'] . ' ' . $user['firstname'] . ' ' . $user['lastname'],
                'phone'           => $user['phone'],
                'role'            => $user['role'],
                'logged_in'       => true
            ]);

            return redirect()->to('/dashboard');
        }

        return redirect()->back()->withInput()->with('errors', ['login' => 'Usuario o contraseña incorrectos']);
    }

    // Muestra el formulario de Registro
    public function Register()
    {
        return view('Authentification/RegisterView');
    }

    // Procesa el registro de nuevos usuarios
    public function registerProcess()
    {
        $rules = [
            'name'      => 'required|alpha',
            'firstName' => 'required|alpha',
            'lastName'  => 'required|alpha',
            'gender'    => 'required|in_list[M,F]',
            'phone'     => 'required|min_length[10]|numeric|is_unique[users.phone]',
            'role'      => 'required|in_list[profesor,alumno]',
            'password'  => 'required|min_length[6]|matches[confirm_password]',
            'confirm_password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $usersModel = new UsersModel();
        $phone = $this->request->getPost('phone');

        $usersModel->insert([
            'matricula' => $phone, // Usas el phone como matrícula según tu lógica anterior
            'name'      => strtoupper($this->request->getPost('name')),
            'firstname' => strtoupper($this->request->getPost('firstName')),
            'lastname'  => strtoupper($this->request->getPost('lastName')),
            'gender'    => $this->request->getPost('gender'),
            'phone'     => $phone,
            'role'      => $this->request->getPost('role'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'status'    => 1,
            'locked'    => 0
        ]);

        return redirect()->to(route_to('loginForm'))->with('success', 'Usuario registrado correctamente');
    }

    // Función para cerrar sesión (LA QUE TE DABA EL ERROR 404)
    public function logout()
    {
        session()->destroy();
        return redirect()->to(route_to('loginForm'));
    }

    public function Forget()
    {
        return view('Authentification/ForgetView');
    }
}