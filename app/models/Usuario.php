<?php
require_once __DIR__ . '/../config/database.php';

class Usuario
{
    public static function contarPorRol($rol_id)
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE rol_id = ?");
        $stmt->execute([$rol_id]);
        return $stmt->fetchColumn();
    }

    public static function todos()
    {
        $pdo = Database::connect();
        $stmt = $pdo->query("SELECT id, nombre, email, rol_id FROM usuarios");
        return $stmt->fetchAll();
    }

    public static function crear($data)
    {
        $pdo = Database::connect();

        $stmt = $pdo->prepare(
            "INSERT INTO usuarios (nombre, email, password, rol_id)
         VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([
            $data['nombre'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['rol_id']
        ]);
    }
}
