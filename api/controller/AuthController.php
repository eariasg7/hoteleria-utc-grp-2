<?php

namespace App\Controllers;

use App\Services\UserService;

class AuthController {

    public function __construct(private UserService $service) {}

    public function login() {
        $credenciales = $this->leerJson();
        $usuario = $this->service->findByCredentials($credenciales);
        
        if (!$usuario) {
            http_response_code(403);
            echo json_encode(["error" => "Email y/o contraseña incorrectos"]);
            return;
        }

        session_start();

        $_SESSION['usuario'] = $usuario['nombre'];
        $_SESSION['rol'] = $usuario['rol'];

        echo json_encode([
            "success" => true,
            "usuario" => $usuario
        ]);

        return;
    }

    public function registrarse() {
        $userdata = $this->leerJson();
        foreach ($userdata as $key => $value) {
            if(empty($value)) {
                http_response_code(400);
                echo json_encode(["error" => "Faltan datos: $value"]);
                return;
            }
        }
        $this->service->registrarse($userdata);

        session_start();

        $_SESSION['usuario'] = $userdata['nombre'];
        $_SESSION['rol'] = $userdata['rol'];

        echo json_encode([
            "success" => true,
            "mensaje" => "Usuario registrado correctamente",
            "datos"   => $userdata,
        ]);
        return;
    }

    private function leerJson(): array {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }
}