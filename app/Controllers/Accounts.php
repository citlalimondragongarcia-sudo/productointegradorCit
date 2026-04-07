<?php

namespace App\Controllers;

use App\Models\AccountsModel;

class Accounts extends BaseController
{
    public function create()
    {
        $accountsModel = new AccountsModel();

        $newAccount = [
            'fk_user' => 1,
            'state' => 'active',
            'balance' => 1000.00,          
        ];

        if ($accountsModel->insert($newAccount)) {
            echo "Account created successfully.";
        } else {
            print_r($accountsModel->errors());
        }

        echo " Create Accounts";
    }

    public function read()
    {
        $accountsModel = new AccountsModel();

        $data = $accountsModel->findAll();

        return $this->response->setJSON($data);
    }
}