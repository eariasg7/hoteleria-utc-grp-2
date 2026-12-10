<?php

namespace App\Repositories;

use PDO;
use App\Config\Database;
use App\Models\Usuario;
use DateTime;

class UsuarioRepository {

    private PDO $pdo;

    public function __construct() { 
         $this->pdo = Database::getConnection();
    }

    public function findById(int $id) {
        $query = $this->pdo->prepare("Select * FROM usuarios WHERE id = :id");
        $query->execute([$id]);
        return $query->fetch() ?: null;
    }

    public function findByEmalPassword(string $email, string $password) {
        $query = $this->pdo->prepare("Select * FROM usuarios WHERE email = :email and contrasena = :contrasena");
        $query->execute([
            ':email' => $email, 
            ':contrasena' => $password
        ]);
        return $query->fetch() ?: null;
    }

    public function insertUsuario(Usuario $usuario) : Usuario {
        $fechaActual = new DateTime();
        $query = $this->pdo->prepare("INSERT INTO usuarios (nombre, usuario, contrasena, email, rol, creado_en) 
        VALUES (:nombre, :usuario, :contrasena, :email, :rol, :creado)");

        $query->execute([
            ':nombre' => $usuario->getNombre(),
            ':usuario' => $usuario->getUsuario(), 
            ':contrasena' => $usuario->getConstrasena(), 
            ':email' => $usuario->getEmail(),
            ':rol' => $usuario->getRol(), 
            ':creado' => $fechaActual->format('Y-m-d H:i:s')
        ]);

        return $usuario;
    }
}