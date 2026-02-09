<?php
require_once 'app/config/database.php';

class Paciente
{
    public static function todos()
    {
        $db = Database::connect();
        $stmt = $db->query("SELECT * FROM pacientes WHERE activo = 1 ORDER BY nombre");
        return $stmt->fetchAll();
    }

    public static function buscarPorId($id)
    {
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM pacientes WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function buscarPorDni($dni)
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("SELECT * FROM pacientes WHERE dni = ?");
        $stmt->execute([$dni]);
        return $stmt->fetch();
    }

    public static function crear($data)
    {
        $db = Database::connect();
        $stmt = $db->prepare("
            INSERT INTO pacientes (dni, nombre, telefono, email)
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['dni'],
            $data['nombre'],
            $data['telefono'] ?? null,
            $data['email'] ?? null
        ]);
    }

    public static function actualizar($id, $data)
    {
        $db = Database::connect();
        $stmt = $db->prepare("
            UPDATE pacientes
            SET dni = ?, nombre = ?, telefono = ?, email = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['dni'],
            $data['nombre'],
            $data['telefono'],
            $data['email'],
            $id
        ]);
    }

    public static function desactivar($id)
    {
        $db = Database::connect();
        $stmt = $db->prepare("UPDATE pacientes SET activo = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
