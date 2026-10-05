<?php

namespace App\Repositories;

use PDO;
use App\Config\Database;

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
}