<?php

namespace App\Config;

use PDO;
use PDOException;

class Database {
    private static ?PDO $pdo = null;

    private function __construct() {}

    public static function getConnection(): PDO {
        if (self::$pdo === null) {
            $host = getenv('DB_HOST') ?: 'localhost';
            $bd   = getenv('DB_NAME') ?: 'hotel_db';
            $user = getenv('DB_USER') ?: 'root';
            $pass = getenv('DB_PASS') ?: '1234';

            try {
                self::$pdo = new PDO(
                    "mysql:host=$host;dbname=$bd;charset=utf8mb4",
                    $user,
                    $pass,
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES   => false,
                    ]
                );
            } catch (PDOException $e) {
                error_log("Error de conexión: " . $e->getMessage());
                throw new \RuntimeException("Error de conexión con la base de datos");
            }
        }
        return self::$pdo;
    }
}