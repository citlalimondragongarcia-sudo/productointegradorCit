<?php


namespace App\Controllers\Api;

use App\Controllers\BaseController;

class ApiTelegram extends BaseController
{
    public function telegram()
    {
        $token   = "8586320151:AAEk3pktHUqoZf_EFYKvbU2K-i6O2cfhb0Q";
        $chatId  = "1390465713";
        $mensaje = "¡Hola desde CodeIgniter 4!\nEste es un aviso automático [Pedro].";

        $url = "https://api.telegram.org/bot{$token}/sendMessage";

        $client = \Config\Services::curlrequest();

        try {

            $response = $client->post($url, [
                'form_params' => [
                    'chat_id'    => $chatId,
                    'text'       => $mensaje,
                    'parse_mode' => 'Markdown'
                ]
            ]);

            $resultado = json_decode($response->getBody());

            if ($resultado->ok) {
                return "Mensaje enviado con éxito.";
            } else {
                return "Error de Telegram: " . $resultado->description;
            }

        } catch (\Exception $e) {

            return "Error en la conexión: " . $e->getMessage();

        }
    }
}






/*
namespace App\Controllers\Api;

use App\Controllers\BaseController; 
//use App\Models\PersonsModel;

class ApiTelegram extends BaseController
{
    public function telegram()
    {
        // token: 8586320151:AAEk3pktHUqoZf_EFYKvbU2K-i6O2cfhb0Q
        //chatId: 
        $token      ="8586320151:AAEk3pktHUqoZf_EFYKvbU2K-i6O2cfhb0Q";
        $chatId     ="1390465713";
        $mensaje    ="¡Hola desde CodeIgniter 4!\nEste es un aviso automático [Pedro].";
        $url        ="https://api.telegram.org/bot{$token}/sendMessage";

        $client     ="https://api.telegram.org/bot{$token}/sendMessage";

        try

        {
            $response = $client->post($url, [
                'form_params' => [
                    'chat_id'       => $chatId,
                    'text'          =>$mensaje,
                    'parse_mode'    =>'Markdown'
                ]
            ]);

            $resultado = json_decode($response->getBody());
            if ($resultado->ok)
                {
                    return "Mensaje enviado con éxito.";
                }
                else
                    {
                        return "error de Telegram:" . $resultado->descripcion;
                    }
        }
        catch (\Exception $e)
        {
            return "Error en la conexión:" . $e->getMessage();
        }        
    }
}

*/