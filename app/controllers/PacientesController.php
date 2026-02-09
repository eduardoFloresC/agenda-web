<?php
require_once 'BaseController.php';
require_once 'app/models/Paciente.php';

class PacientesController extends BaseController
{
    public function index()
    {
        $this->auth([1, 2]); // admin / secretaria
        $pacientes = Paciente::todos();
        require_once 'app/views/pacientes/index.php';
    }

    public function crear()
    {
        $this->auth([1, 2]);
        require_once 'app/views/pacientes/crear.php';
    }

    public function guardar()
    {
        $this->auth([1, 2]);

        if (empty($_POST['dni']) || empty($_POST['nombre'])) {
            die("Faltan datos obligatorios");
        }

        Paciente::crear($_POST);
        header("Location: index.php?c=pacientes&a=index");
        exit;
    }

    public function editar()
    {
        $this->auth([1, 2]);
        $paciente = Paciente::buscarPorId($_GET['id']);
        require_once 'app/views/pacientes/editar.php';
    }

    public function actualizar()
    {
        $this->auth([1, 2]);
        Paciente::actualizar($_POST['id'], $_POST);
        header("Location: index.php?c=pacientes&a=index");
        exit;
    }

    public function eliminar()
    {
        $this->auth([1]);
        Paciente::desactivar($_GET['id']);
        header("Location: index.php?c=pacientes&a=index");
        exit;
    }

    public function buscarPorDni()
    {
        if (empty($_GET['dni'])) {
            echo json_encode(null);
            return;
        }

        require_once 'app/models/Paciente.php';

        $paciente = Paciente::buscarPorDni($_GET['dni']);

        header('Content-Type: application/json');
        echo json_encode($paciente);
    }
}
