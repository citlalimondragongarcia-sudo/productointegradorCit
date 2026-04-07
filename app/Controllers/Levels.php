<?php

namespace App\Controllers;

use App\Models\LevelsModel;

class Levels extends BaseController
{
    public function create()
    {
        $levelsModel = new LevelsModel();
        
        $cat_levels = 
        [
            'level' => 'Project'
        ];

        if ($levelsModel->insert($cat_levels)) 
        {
            return $this->response->setJSON([
                'status'  => '200',
                'message' => 'Nivel insertado con exito'
            ]); 
        } 
        else 
        {
            return $this->response->setJSON([
                'status'  => '500',
                'message' => 'Se produjo un error'
            ]); 
        }
    }

    public function read()
    {
        $levelsModel = new LevelsModel();
        $cat_levels = $levelsModel->findAll();

        return $this->response->setJSON(['levels' => $cat_levels]); 
    }

    public function delete($pk_level = null)
    {
        $levelsModel = new LevelsModel();

        $level = $levelsModel->find($pk_level);
        
        if (empty($level))
        {
            return $this->response->setJSON([
                'status'  => '400',
                'message' => 'Nivel solicitado incorrectamente'
            ]); 
        }
        else
        {
            $status = $levelsModel->delete($pk_level);

            return $this->response->setJSON([
                'status'  => $status,
                'message' => 'Nivel eliminado correctamente'
            ]); 
        }
    }

    public function update($pk_level = null)
    {
        $levelsModel = new LevelsModel();

        $cat_levels = 
        [
            'level' => 'Driver'
        ];

        $level = $levelsModel->find($pk_level);

        if (empty($level))
        {
            return $this->response->setJSON([
                'status'  => '400',
                'message' => 'Level incorrect!'
            ]); 
        }
        else
        {
            $status = $levelsModel->update($pk_level, $cat_levels);

            return $this->response->setJSON([
                'status'  => $status,
                'message' => 'Nivel actualizado correctamente'
            ]); 
        }
    }

    public function apiCreate()
    {
        $level = $this->request->getPost('level');
        
        if ($level == null)
        {
            return $this->response->setJSON([
                'status'  => 400,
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
                    'status'  => 200,
                    'message' => 'Nivel creado correctamente',
                    'icon'    => 'success',
                ]);
            } 
            else 
            {
                return $this->response->setJSON([
                    'status'  => 400,
                    'message' => 'Error al crear un nivel',
                    'icon'    => 'error',
                ]);
            }
        }
    }

    public function apiDelete()
    {
        $pk_level = $this->request->getPost('pk_level');
        
        if ($pk_level == null)
        {
            return $this->response->setJSON([
                'status'  => 400,
                'message' => 'Variable no encontrada'
            ]);
        }
        else
        {
            $levelsModel = new LevelsModel();
            $status = $levelsModel->delete($pk_level);

            if ($status) 
            {
                return $this->response->setJSON([
                    'status'  => 200,
                    'message' => 'Nivel eliminado correctamente',
                    'icon'    => 'success',
                ]);
            } 
            else 
            {
                return $this->response->setJSON([
                    'status'  => 400,
                    'message' => 'Error al eliminar el nivel',
                    'icon'    => 'error',
                ]);
            }
        }
    }

    public function apiUpdate()
    {
        $pk_level = $this->request->getPost('pk_level');
        $level    = $this->request->getPost('level');

        if ($pk_level == null || $level == null)
        {
            return $this->response->setJSON([
                'status'  => 400,
                'message' => 'Variables no encontradas',
                'icon'    => 'error'
            ]);
        }
        else
        {
            $levelsModel = new LevelsModel();

            $data = [
                'level' => $level
            ];

            $status = $levelsModel->update($pk_level, $data);

            if ($status)
            {
                return $this->response->setJSON([
                    'status'  => 200,
                    'message' => 'Nivel actualizado correctamente',
                    'icon'    => 'success'
                ]);
            }
            else
            {
                return $this->response->setJSON([
                    'status'  => 400,
                    'message' => 'Error al actualizar el nivel',
                    'icon'    => 'error'
                ]);
            }
        }
    }
}