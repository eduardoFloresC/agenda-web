<?php
require_once 'BaseController.php';
require_once 'app/models/Usuario.php';
require_once 'app/models/Turno.php';
require_once 'app/models/Profesional.php';

class AdminController extends BaseController
{
    public function dashboard()
    {
        $this->auth([1]);

        $turnosHoy     = Turno::contarHoy();
        $profesionales = Profesional::contarActivos();
        $pacientes     = Usuario::contarPorRol(4); // si aún no existe, ahora te explico

        require_once 'app/views/admin/dashboard.php';
    }
}
