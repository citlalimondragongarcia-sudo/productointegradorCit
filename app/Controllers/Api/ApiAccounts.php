<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController; 
use App\Models\AccountsModel;

class ApiAccounts extends BaseController
{

    public function accountCreate()
    {
        $fk_user = $this->request->getPost('fk_user');
        $state   = $this->request->getPost('state');
        $balance = $this->request->getPost('balance');

        if($fk_user == null || $state == null || $balance == null)
        {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Variables incompletas'
            ]);
        }
        else
        {
            $accountsModel = new AccountsModel();

            $newAccount = [
                'fk_user' => $fk_user,
                'state'   => $state,
                'balance' => $balance
            ];

            if($accountsModel->insert($newAccount))
            {
                return $this->response->setJSON([
                    'status' => 200,
                    'message' => 'Cuenta creada exitosamente'
                ]);
            }
            else
            {
                return $this->response->setJSON([
                    'status' => 400,
                    'message' => 'Error al crear la cuenta'
                ]);
            }
        }
    }


    public function accountRead()
    {
        $accountsModel = new AccountsModel();

        $accounts = $accountsModel->findAll();

        if($accounts)
        {
            return $this->response->setJSON([
                'status' => 200,
                'data' => $accounts
            ]);
        }
        else
        {
            return $this->response->setJSON([
                'status' => 404,
                'message' => 'No se encontraron cuentas'
            ]);
        }
    }


    public function accountUpdate()
    {
        $pk_account = $this->request->getPost('pk_account');
        $state      = $this->request->getPost('state');
        $balance    = $this->request->getPost('balance');

        if(!$pk_account || !$state || !$balance)
        {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Datos incompletos'
            ]);
        }

        $accountsModel = new AccountsModel();

        $account = $accountsModel->find($pk_account);

        if(!$account)
        {
            return $this->response->setJSON([
                'status' => 404,
                'message' => 'Cuenta no encontrada'
            ]);
        }

        if($accountsModel->update($pk_account, [
            'state' => $state,
            'balance' => $balance
        ]))
        {
            return $this->response->setJSON([
                'status' => 200,
                'message' => 'Cuenta actualizada correctamente'
            ]);
        }
        else
        {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'No hubo cambios o error al actualizar'
            ]);
        }
    }


    public function accountDelete()
    {
        $pk_account = $this->request->getPost('pk_account');

        if($pk_account == null)
        {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Variable no encontrada'
            ]);
        }
        else
        {
            $accountsModel = new AccountsModel();

            if($accountsModel->delete($pk_account))
            {
                return $this->response->setJSON([
                    'status' => 200,
                    'message' => 'Cuenta eliminada correctamente'
                ]);
            }
            else
            {
                return $this->response->setJSON([
                    'status' => 400,
                    'message' => 'Error al eliminar la cuenta'
                ]);
            }
        }
    }
}