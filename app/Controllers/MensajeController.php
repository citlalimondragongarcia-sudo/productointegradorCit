<?php

namespace App\Controllers;

use App\Models\MensajesModel;
use App\Models\UsersModel;

class MensajeController extends BaseController
{
    public function enviar()
    {
        // 1. Recoger datos del formulario
        $matricula = $this->request->getPost('matricula');
        $mensaje   = $this->request->getPost('mensaje');
        $materia   = $this->request->getPost('materia') ?? "Asignatura General";

        // 2. Obtener datos del profesor desde la SESIÓN (configurada en AuthController)
        $nombreProfesor = session()->get('nombre_profesor') ?? "Profesor no identificado";
        $fechaHora      = date('Y-m-d H:i:s');

        // 3. Buscar al alumno para tener su nombre completo
        $userModel = new UsersModel();
        $alumno = $userModel->where('matricula', $matricula)->first();
        $nombreAlumno = $alumno ? $alumno['name'] . " " . $alumno['firstname'] . " " . $alumno['lastname'] : "Desconocido";

        // 4. Guardar en Base de Datos
        $mensajesModel = new MensajesModel();
        $mensajesModel->insert([
            'matricula_alumno' => $matricula,
            'nombre_profesor'  => $nombreProfesor,
            'materia'          => $materia,
            'mensaje'          => $mensaje,
            'fecha'            => $fechaHora
        ]);

        // 5. Preparar el mensaje para TELEGRAM
        $texto = " NUEVO MENSAJE\n\n";
        $texto .= " Alumno: $nombreAlumno\n";
        $texto .= " Matrícula: $matricula\n\n";
        $texto .= " Profesor: $nombreProfesor\n";
        $texto .= " Asignatura: $materia\n";
        $texto .= " Fecha: " . date('d-m-Y') . "\n";
        $texto .= "⏰ Hora: " . date('H:i:s') . "\n\n";
        $texto .= "💬 Mensaje: $mensaje";

        // 6. Configuración de API Telegram
        $token  = "7898632650:AAH0tlDI9F-PIR6SPbV3viXSfPBPOuqaOPo";
        $chatId = "8693554499";
        $url    = "https://api.telegram.org/bot{$token}/sendMessage";

        $client = \Config\Services::curlrequest();

        try {
            $client->post($url, [
                'form_params' => [
                    'chat_id' => $chatId,
                    'text'    => $texto,
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error Telegram: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Mensaje enviado a Telegram y guardado en BD');
    }
}