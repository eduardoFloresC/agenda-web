<?php

class AuthController
{
    public function login()
    {
        require_once 'app/views/auth/login.php';
    }

    public function validar()
    {
        if (empty($_POST['email']) || empty($_POST['password'])) {
            die("⚠️ Datos incompletos");
        }

        try {
            $pdo = Database::connect();

            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
            $stmt->execute([$_POST['email']]);

            $usuario = $stmt->fetch();

            if (!$usuario) {
                die("❌ Usuario no existe");
            }

            if (!password_verify($_POST['password'], $usuario['password'])) {
                die("❌ Password incorrecto");
            }

            // ✅ SESIÓN: una sola vez
            session_start();
            $_SESSION['user_id'] = $usuario['id'];
            $_SESSION['rol_id']  = $usuario['rol_id'];

            // ✅ Redirección por rol
            switch ($usuario['rol_id']) {
                case 1:
                    header("Location: index.php?c=admin&a=dashboard");
                    break;
                case 2:
                    header("Location: index.php?c=secretaria&a=dashboard");
                    break;
                case 3:
                    header("Location: index.php?c=profesional&a=dashboard");
                    break;
                default:
                    die("❌ Rol no válido");
            }
            exit;
        } catch (PDOException $e) {
            die("❌ Error DB: " . $e->getMessage());
        }
    }

    public function logout()
    {
        session_start();
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
