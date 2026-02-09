<?php

class Especialidad
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll()
    {
        $sql = "SELECT * FROM especialidades ORDER BY id";
        return $this->db->query($sql)->fetchAll();
    }

    public function save($nombre)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO especialidades (nombre) VALUES (?)"
        );
        return $stmt->execute([$nombre]);
    }

    public static function buscar($id)
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("SELECT * FROM especialidades WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function actualizar($id, $nombre)
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("UPDATE especialidades SET nombre = ? WHERE id = ?");
        return $stmt->execute([$nombre, $id]);
    }

    public static function eliminar($id)
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("DELETE FROM especialidades WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
