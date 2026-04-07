<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController; 
use App\Models\PersonsModel;

class ApiPersons extends BaseController
{
    // CREATE
    public function personCreate()
    {
        $pk_phone   = $this->request->getPost('pk_phone');
        $person     = $this->request->getPost('person');
        $first_name = $this->request->getPost('first_name');
        $last_name  = $this->request->getPost('last_name');
        $gender     = $this->request->getPost('gender');
        $birthday   = $this->request->getPost('birthday');

        if($pk_phone == null || $person == null || $first_name == null || $last_name == null || $gender == null)
        {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Variables no encontradas'
            ]);
        }
        else
        {
            $personsModel = new PersonsModel();

            $newPerson = [
                'pk_phone'   => $pk_phone,
                'person'     => $person,
                'first_name' => $first_name,
                'last_name'  => $last_name,
                'gender'     => $gender,
                'birthday'   => $birthday
            ];

            if($personsModel->insert($newPerson))
            {
                return $this->response->setJSON([
                    'status' => 200,
                    'message' => 'Persona creada exitosamente'
                ]);
            }
            else
            {
                return $this->response->setJSON([
                    'status' => 400,
                    'message' => 'Error al crear la persona'
                ]);
            }
        }
    }

    // READ
    public function personRead()
    {
        $personsModel = new PersonsModel();

        $persons = $personsModel->findAll();

        if($persons)
        {
            return $this->response->setJSON([
                'status' => 200,
                'data' => $persons
            ]);
        }
        else
        {
            return $this->response->setJSON([
                'status' => 404,
                'message' => 'No se encontraron personas'
            ]);
        }
    }

    // UPDATE
    public function personUpdate()
    {
        $pk_phone   = $this->request->getPost('pk_phone');
        $person     = $this->request->getPost('person');
        $first_name = $this->request->getPost('first_name');
        $last_name  = $this->request->getPost('last_name');
        $gender     = $this->request->getPost('gender');
        $birthday   = $this->request->getPost('birthday');

        if($pk_phone == null)
        {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Variable no encontrada'
            ]);
        }
        else
        {
            $personsModel = new PersonsModel();

            $data = [];

            if($person != null)     $data['person']     = $person;
            if($first_name != null) $data['first_name'] = $first_name;
            if($last_name != null)  $data['last_name']  = $last_name;
            if($gender != null)     $data['gender']     = $gender;
            if($birthday != null)   $data['birthday']   = $birthday;

            if($personsModel->update($pk_phone, $data))
            {
                return $this->response->setJSON([
                    'status' => 200,
                    'message' => 'Persona actualizada correctamente'
                ]);
            }
            else
            {
                return $this->response->setJSON([
                    'status' => 400,
                    'message' => 'Error al actualizar la persona'
                ]);
            }
        }
    }

    // DELETE
    public function personDelete()
    {
        $pk_phone = $this->request->getPost('pk_phone');

        if($pk_phone == null)
        {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Variable no encontrada'
            ]);
        }
        else
        {
            $personsModel = new PersonsModel();

            if($personsModel->delete($pk_phone))
            {
                return $this->response->setJSON([
                    'status' => 200,
                    'message' => 'Persona eliminada correctamente'
                ]);
            }
            else
            {
                return $this->response->setJSON([
                    'status' => 400,
                    'message' => 'Error al eliminar la persona'
                ]);
            }
        }
    }
}

    /*
    public function create()
    {
        $personsModel = new PersonsModel();

        $newPerson = [
            'pk_phone'   => '7122260825',
            'person'     => 'Pedro',
            'first_name' => 'Ruiz',
            'last_name'  => 'Blas',
            'gender'     => 'M',
            'birthday'   => '2004-01-30'
        ];

        if ($personsModel->insert($newPerson)) {
            echo "Person created successfully.";
        } else {
            print_r($personsModel->errors());
        }

        echo " Create Persons";
    }

    public function read()
    {
        $personsModel = new PersonsModel();

        $data = $personsModel->findAll();

        return $this->response->setJSON($data);
    }
    */

