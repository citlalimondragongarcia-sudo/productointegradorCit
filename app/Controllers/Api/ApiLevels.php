<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\LevelsModel;

class ApiLevels extends BaseController
{
    public function levelCreate()
    {
        $level = $this->request->getPost('level');

        if($level == null)
            {
                return $this->response->setJSON([
                    'status' => 400,
                    'message' => 'Variable no encontrada'
                ]);
            }
        else
        {
            $levelsModel = new LevelsModel();

            $newLevel =
                [
                    'level' => $level
                ];
        if ($levelsModel->insert($newLevel))
            {
            return $this->response->setJSON([
                'status' => 200,
                'message' => 'Nivel creado exitosamente'
                ]);
            }
        else
            {
                return $this->response->setJSON([[
                'status' => 400,
                'message' => 'Error al crear el nivel'
                ]]);
            }
        }
    }

    public function levelRead()
    {
        $levelsModel = new LevelsModel();

        $levels = $levelsModel->findAll();

        if($levels)
        {
            return $this->response->setJSON([
                'status' => 200,
                'data' => $levels
            ]);
        }
        else
        {
            return $this->response->setJSON([
                'status' => 404,
                'message' => 'No se encontraron niveles'
            ]);
        }
    }

    public function levelUpdate()
{
    $pk_level = $this->request->getPost('pk_level');
    $level = $this->request->getPost('level');

    if(!$pk_level || !$level)
    {
        return $this->response->setJSON([
            'status' => 400,
            'message' => 'Datos incompletos'
        ]);
    }

    $levelsModel = new LevelsModel();

    if($levelsModel->update($pk_level, ['level' => $level]))
    {
        return $this->response->setJSON([
            'status' => 200,
            'message' => 'Nivel actualizado correctamente'
        ]);
    }
    else
    {
        return $this->response->setJSON([
            'status' => 400,
            'message' => 'Error al actualizar'
        ]);
    }
}

    public function levelDelete()
    {
        $pk_level = $this->request->getPost('pk_level');

        if($pk_level == null)
        {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Variable no encontrada'
            ]);
        }
        else
        {
            $levelsModel = new LevelsModel();

            if($levelsModel->delete($pk_level))
            {
                return $this->response->setJSON([
                    'status' => 200,
                    'message' => 'Nivel eliminado correctamente'
                ]);
            }
            else
            {
                return $this->response->setJSON([
                    'status' => 400,
                    'message' => 'Error al eliminar el nivel'
                ]);
            }
        }
    }
}

    /*
    public function create()
    {
       $levelsModel = new LevelsModel();

       $newLevel =
       [
            'level' => 'User'
       ];

       if ($levelsModel->insert($newLevel)) {
            echo "Level created successfully.";
       } 
       else 
        {
            print_r($levelsModel->errors());
        }
        echo "Create Levels";
    }

    public function read()
    {
        $levelsModel = new LevelsModel();
        
        $data = $levelsModel->findAll();

        return $this->response->setJSON($data);
    }
    */
