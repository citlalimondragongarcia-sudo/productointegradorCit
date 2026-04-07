<?php

namespace App\Controllers;

use App\Models\UsersModel;
use App\Models\MensajesModel;

class Dashboard extends BaseController
{
    
    public function index()
    {
        $model = new UsersModel();
        $mensajesModel = new MensajesModel();

        $role = session()->get('role');
        $userId = session()->get('user_id');

        $data = [
            'role' => $role
        ];

        // 🔥 PROFESOR → VER ALUMNOS
        if ($role === 'profesor') {
            $data['alumnos'] = $model->where('role', 'alumno')->findAll();
        }

        // 🔥 ALUMNO → VER SUS DATOS + MENSAJES
        if ($role === 'alumno') {
            $data['usuario'] = $model
                ->where('matricula', $userId)
                ->first();

            // 🔥 MENSAJES DEL ALUMNO
            $data['mensajes'] = $mensajesModel
                ->where('matricula_alumno', $userId)
                ->orderBy('fecha', 'DESC')
                ->findAll();
        }

        return view('dashboard', $data);
    }

    // 🔥 MÉTODO PARA ENVIAR MENSAJE + TELEGRAM
    public function enviarMensaje()
    {
        $mensajesModel = new MensajesModel();
        $usersModel    = new UsersModel();

        $matricula = $this->request->getPost('matricula');
        $mensaje   = $this->request->getPost('mensaje');

        // 🔥 DATOS DEL PROFESOR
        $profesorId = session()->get('user_id');
        $profesor   = $usersModel->where('matricula', $profesorId)->first();

        $nombreProfesor = $profesor['name'] . ' ' . $profesor['lastname'];
        $materia = "Programación"; // puedes cambiarlo luego

        $fechaHora = date('Y-m-d H:i:s');

        // 🔥 MENSAJE PARA TELEGRAM
        $texto = "📚 Nuevo mensaje\n\n"
               . "Profesor: $nombreProfesor\n"
               . "Materia: $materia\n"
               . "Alumno: $matricula\n\n"
               . "Mensaje:\n$mensaje\n\n"
               . "Fecha: $fechaHora";

        // 🔥 TELEGRAM
        $token  = "TU_TOKEN_AQUI";
        $chatId = "TU_CHAT_ID_AQUI";

        $url = "https://api.telegram.org/bot{$token}/sendMessage";

        $client = \Config\Services::curlrequest();

        try {
            $client->post($url, [
                'form_params' => [
                    'chat_id' => $chatId,
                    'text'    => $texto
                ]
            ]);
        } catch (\Exception $e) {
            // opcional
        }

        // 🔥 GUARDAR EN BD
        $mensajesModel->insert([
            'matricula_alumno' => $matricula,
            'nombre_profesor'  => $nombreProfesor,
            'materia'          => $materia,
            'mensaje'          => $mensaje,
            'fecha'            => $fechaHora
        ]);

        return redirect()->to('/dashboard');
    }
}