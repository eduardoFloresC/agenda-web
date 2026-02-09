<?php
require_once __DIR__ . '/../config/database.php';

class Turno
{

    public static function crear($data)
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("
        INSERT INTO turnos (paciente_id, profesional_id, fecha, hora)
        VALUES (?, ?, ?, ?)
    ");

        return $stmt->execute([
            $data['paciente_id'],
            $data['profesional_id'],
            $data['fecha'],
            $data['hora']
        ]);
    }

    public static function contarHoy()
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM turnos WHERE fecha = CURDATE()"
        );
        $stmt->execute();
        return $stmt->fetchColumn();
    }
    public static function delDia($fecha)
    {
        try {
            $db = Database::connect();
            $stmt = $db->prepare(
                "SELECT * FROM turnos WHERE fecha = ? ORDER BY hora"
            );
            $stmt->execute([$fecha]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            die("❌ Error Turno::delDia → " . $e->getMessage());
        }
    }

    public static function mover($id, $hora)
    {
        try {
            $db = Database::connect();
            $stmt = $db->prepare(
                "UPDATE turnos SET hora = ? WHERE id = ?"
            );
            return $stmt->execute([$hora, $id]);
        } catch (PDOException $e) {
            die("❌ Error Turno::mover → " . $e->getMessage());
        }
    }

    public static function filtrados($fecha = null, $profesionalId = null)
    {
        $db = Database::connect();

        $sql = "
    SELECT 
        t.*,
        p.nombre AS paciente_nombre,
        p.dni AS paciente_dni
    FROM turnos t
    INNER JOIN pacientes p ON p.id = t.paciente_id
    WHERE 1=1
";
        $params = [];

        if ($fecha) {
            $sql .= " AND fecha = ?";
            $params[] = $fecha;
        }

        if ($profesionalId) {
            $sql .= " AND profesional_id = ?";
            $params[] = $profesionalId;
        }

        $sql .= " ORDER BY fecha, hora";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    public static function porProfesional($profesionalId, $fecha = null)
    {
        $db = Database::connect();

        $sql = "SELECT * FROM turnos WHERE profesional_id = ?";
        $params = [$profesionalId];

        if ($fecha) {
            $sql .= " AND fecha = ?";
            $params[] = $fecha;
        }

        $sql .= " ORDER BY fecha, hora";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public static function porUsuarioProfesional($userId, $fecha = null)
    {
        $pdo = Database::connect();

        $sql = "
        SELECT t.* 
        FROM turnos t
        INNER JOIN profesionales p ON p.id = t.profesional_id
        WHERE p.usuario_id = ?
    ";

        $params = [$userId];

        if ($fecha) {
            $sql .= " AND t.fecha = ?";
            $params[] = $fecha;
        }

        $sql .= " ORDER BY t.fecha, t.hora";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }


    public static function todos()
    {
        $pdo = Database::connect();
        $stmt = $pdo->query("SELECT * FROM turnos ORDER BY fecha, hora");
        return $stmt->fetchAll();
    }

    public static function cambiarEstado($id, $estado)
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("UPDATE turnos SET estado=? WHERE id=?");
        $stmt->execute([$estado, $id]);
    }

    public static function asignarProfesional($turnoId, $profesionalId)
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            "UPDATE turnos SET profesional_id=? WHERE id=?"
        );
        $stmt->execute([$profesionalId ?: null, $turnoId]);
    }
}
