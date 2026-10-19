<?php

namespace App\Services;

use App\Models\Usuario;
use App\Repositories\UsuarioRepository;

class UserService {

    public function __construct(private UsuarioRepository $repo) { }

    public function findById(int $id) {
        $u = $this->repo->findById($id);
        return $u;
    }

    public function findByCredentials(array $credentials) {
        $email = trim($credentials['email'] ?? '');
        $clave = $credentials['password'] ?? '';
        $u = $this->repo->findByEmalPassword($email, $clave);
        return $u;
    }

    public function registrarse(array $datos) : void {
        $usuario = new Usuario($datos);
        $this->repo->insertUsuario($usuario);
    }
}