<?php

class BaseController
{
    protected function auth(array $rolesPermitidos)
    {
        session_start();

        if (!isset($_SESSION['user_id'], $_SESSION['rol_id'])) {
            die("⚠️ Sesión no iniciada");
        }

        if (!in_array($_SESSION['rol_id'], $rolesPermitidos)) {
            die("⛔ Acceso denegado");
        }
    }
}
