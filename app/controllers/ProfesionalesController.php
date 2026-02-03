<?php

require_once 'BaseController.php';
require_once 'app/models/Profesional.php';

class ProfesionalesController extends BaseController
{
    private function authAdmin()
    {
        session_start();
        if ($_SESSION['rol_id'] != 1) {
            die("Acceso denegado");
        }
    }

    public function index()
    {
        $this->authAdmin();
        require_once 'app/models/Profesional.php';
        $profesionales = Profesional::todos();
        require_once 'app/views/profesionales/index.php';
    }

    public function crear()
    {
        $this->authAdmin();
        require_once 'app/views/profesionales/crear.php';
    }

    public function guardar()
    {
        $this->authAdmin();
        require_once 'app/models/Profesional.php';

        Profesional::crear([
            'usuario_id'     => $_POST['usuario_id'] ?? null,
            'nombre'         => $_POST['nombre'],
            'especialidad'   => $_POST['especialidad'],
            'duracion_turno' => $_POST['duracion_turno']
        ]);

        header("Location: index.php?c=profesionales&a=index");
        exit;
    }
}
