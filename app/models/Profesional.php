<?php
require_once __DIR__ . '/../config/database.php';

class Profesional
{
    public static function todos()
    {
        $db = Database::connect();
        $stmt = $db->query("
            SELECT p.*, u.email 
            FROM profesionales p
            LEFT JOIN usuarios u ON u.id = p.usuario_id
            WHERE p.activo = 1
            ORDER BY p.nombre
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function crear($data)
    {
        $db = Database::connect();
        $stmt = $db->prepare("
            INSERT INTO profesionales 
            (usuario_id, nombre, especialidad, duracion_turno, activo)
            VALUES (?, ?, ?, ?, 1)
        ");
        $stmt->execute([
            $data['usuario_id'] ?: null,
            $data['nombre'],
            $data['especialidad'],
            $data['duracion_turno']
        ]);
    }
}

