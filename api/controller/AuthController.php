<?php

namespace App\Controllers;

use App\Services\UserService;

class AuthController {

    public function __construct(private UserService $service) {}

    public function login() {
        $credenciales = $this->leerJson();
        $usuario = $this->service->findByCredentials($credenciales);
        
        if (!$usuario) {
            http_response_code(400);
            echo json_encode(["error" => "Email y contraseña son obligatorios"]);
            return;
        }

        return $usuario;
    }

    private function leerJson(): array {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }
}