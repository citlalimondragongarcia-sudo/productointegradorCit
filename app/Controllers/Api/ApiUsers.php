<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UsersModel;

class ApiUsers extends BaseController
{

    public function userCreate()
    {
        $fk_phone = $this->request->getPost('fk_phone');
        $fk_level = $this->request->getPost('fk_level');
        $password = $this->request->getPost('password');
        $locked   = $this->request->getPost('locked');

        if($fk_phone == null || $fk_level == null || $password == null)
        {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Variables no encontradas'
            ]);
        }
        else
        {
            $usersModel = new UsersModel();

            $newUser = [
                'fk_phone' => $fk_phone,
                'fk_level' => $fk_level,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'locked'   => $locked ?? 0
            ];

            if($usersModel->insert($newUser))
            {
                return $this->response->setJSON([
                    'status' => 200,
                    'message' => 'Usuario creado exitosamente'
                ]);
            }
            else
            {
                return $this->response->setJSON([
                    'status' => 400,
                    'message' => 'Error al crear el usuario'
                ]);
            }
        }
    }

    public function userRead()
    {
        $usersModel = new UsersModel();

        $users = $usersModel->findAll();

        if($users)
        {
            return $this->response->setJSON([
                'status' => 200,
                'data' => $users
            ]);
        }
        else
        {
            return $this->response->setJSON([
                'status' => 404,
                'message' => 'No se encontraron usuarios'
            ]);
        }
    }

    public function userUpdate()
    {
        $pk_user  = $this->request->getPost('pk_user');
        $fk_phone = $this->request->getPost('fk_phone');
        $fk_level = $this->request->getPost('fk_level');
        $password = $this->request->getPost('password');
        $locked   = $this->request->getPost('locked');

        if($pk_user == null)
        {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Variable no encontrada'
            ]);
        }
        else
        {
            $usersModel = new UsersModel();

            $data = [];

            if($fk_phone != null) $data['fk_phone'] = $fk_phone;
            if($fk_level != null) $data['fk_level'] = $fk_level;
            if($password != null) $data['password'] = password_hash($password, PASSWORD_DEFAULT);
            if($locked != null)   $data['locked']   = $locked;

            if($usersModel->update($pk_user, $data))
            {
                return $this->response->setJSON([
                    'status' => 200,
                    'message' => 'Usuario actualizado correctamente'
                ]);
            }
            else
            {
                return $this->response->setJSON([
                    'status' => 400,
                    'message' => 'Error al actualizar el usuario'
                ]);
            }
        }
    }

    public function userDelete()
    {
        $pk_user = $this->request->getPost('pk_user');

        if($pk_user == null)
        {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Variable no encontrada'
            ]);
        }
        else
        {
            $usersModel = new UsersModel();

            if($usersModel->delete($pk_user))
            {
                return $this->response->setJSON([
                    'status' => 200,
                    'message' => 'Usuario eliminado correctamente'
                ]);
            }
            else
            {
                return $this->response->setJSON([
                    'status' => 400,
                    'message' => 'Error al eliminar el usuario'
                ]);
            }
        }
    }
}


    /*
    public function create()
    {
        $usersModel = new UsersModel();

        $newUser = [
            'fk_phone' => '7122260825',
            'fk_level' => 1,
            'password' => password_hash('123456', PASSWORD_DEFAULT),
            'locked'   => 0
        ];

        if ($usersModel->insert($newUser)) {
            echo "User created successfully.";
        } else {
            print_r($usersModel->errors());
        }

        echo " Create Users";
    }

    public function read()
    {
        $usersModel = new UsersModel();

        $data = $usersModel->findAll();

        return $this->response->setJSON($data);
    }
    */

