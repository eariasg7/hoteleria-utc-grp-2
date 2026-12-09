CREATE DATABASE IF NOT EXISTS hotel_db;

CREATE TABLE IF NOT EXISTS hotel_db.usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL,
    rol VARCHAR(50) NOT NULL,
    contrasena VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO hotel_db.usuarios (nombre, usuario, rol, contrasena, email, creado_en) values ('Juan Perez', 'jperez', 'Administrador', 'jperez', 'jperez@sabana.com', CURDATE());