<?php
require_once 'app/models/Profesional.php';
require_once 'app/models/Especialidad.php';

class ProfesionalesController
{
    private function auth()
    {
        session_start();
        if ($_SESSION['rol_id'] != 1) {
            die("Acceso denegado");
        }
    }

    public function index()
    {
        $this->auth();
        $profesionales = Profesional::todos();
        require_once 'app/views/profesionales/index.php';
    }

    public function crear()
    {
        $this->auth();
        $especialidad = new Especialidad();
        $especialidades = $especialidad->getAll();
        require_once 'app/views/profesionales/crear.php';
    }

    public function guardar()
    {
        $this->auth();
        Profesional::crear($_POST);
        header("Location: index.php?c=profesionales&a=index");
        exit;
    }

    public function editar()
    {
        $this->auth();
        $profesional = Profesional::buscar($_GET['id']);
        $especialidad = new Especialidad();
        $especialidades = $especialidad->getAll();
        require_once 'app/views/profesionales/editar.php';
    }

    public function actualizar()
    {
        $this->auth();
        Profesional::actualizar($_POST['id'], $_POST);
        header("Location: index.php?c=profesionales&a=index");
        exit;
    }

    public function desactivar()
    {
        $this->auth();
        Profesional::desactivar($_GET['id']);
        header("Location: index.php?c=profesionales&a=index");
        exit;
    }
}
