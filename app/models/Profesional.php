<?php
require_once 'app/config/database.php';

class Profesional
{
    public static function todos()
    {
        $pdo = Database::connect();
        $sql = "SELECT p.*, e.nombre AS especialidad_nombre
                FROM profesionales p
                LEFT JOIN especialidades e ON p.especialidad_id = e.id
                WHERE p.activo = 1
                ORDER BY p.nombre";
        return $pdo->query($sql)->fetchAll();
    }

    public static function crear($data)
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("
            INSERT INTO profesionales 
            (usuario_id, especialidad_id, nombre, duracion_turno, activo)
            VALUES (?, ?, ?, ?, 1)
        ");
        return $stmt->execute([
            $data['usuario_id'] ?? null,
            $data['especialidad_id'],
            $data['nombre'],
            $data['duracion_turno']
        ]);
    }

    public static function buscar($id)
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("SELECT * FROM profesionales WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function actualizar($id, $data)
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("
            UPDATE profesionales
            SET especialidad_id = ?, nombre = ?, duracion_turno = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['especialidad_id'],
            $data['nombre'],
            $data['duracion_turno'],
            $id
        ]);
    }

    public static function desactivar($id)
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("UPDATE profesionales SET activo = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function contarActivos()
    {
        $db = Database::connect();
        $stmt = $db->query("SELECT COUNT(*) AS total FROM profesionales WHERE activo = 1");
        return $stmt->fetch()['total'];
    }
}
