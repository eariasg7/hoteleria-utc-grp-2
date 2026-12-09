<?php

namespace App\Models;

use DateTime;

class Usuario {
    private int $id;
    private string $nombre;
    private string $usuario;
    private string $contrasena;
    private string $email;
    private string $rol;
    private DateTime $creado_en;

    public function __construct(array $datos) {
        $this->nombre = trim($datos['nombre'] ?? '');
        $this->usuario = trim($datos['usuario'] ?? '');
        $this->contrasena = trim($datos['contrasena'] ?? '');
        $this->email = trim($datos['email'] ?? '');
        $this->email = trim($datos['rol'] ?? 'Usuario');
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getUsuario(): string {
        return $this->usuario;
    }

    public function getConstrasena(): string {
        return $this->contrasena;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getCreado(): DateTime {
        return $this->creado_en;
    }

    public function getRol(): string {
        return $this->nombre;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }

    public function setUsuario(string $usuario): void {
        $this->usuario = $usuario;
    }

    public function setConstrasena(string $contrasena): void {
        $this->contrasena = $contrasena;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function setCreado(DateTime $creado): void {
        $this->creado_en = $creado;
    }

    public function setRol(string $rol): void {
        $this->rol = $rol;
    }
}