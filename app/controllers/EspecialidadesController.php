<?php
require_once 'BaseController.php';
require_once 'app/models/Especialidad.php';

class EspecialidadesController extends BaseController
{
    public function index()
    {
        $this->auth([1]);

        $especialidad = new Especialidad();
        $especialidades = $especialidad->getAll();

        require_once 'app/views/especialidades/index.php';
    }

    public function crear()
    {
        if ($_POST) {
            $nombre = $_POST['nombre'];

            $especialidad = new Especialidad();
            $especialidad->save($nombre);

            header("Location: index.php?c=especialidades&a=index");
        }
    }
    public function editar()
    {
        $this->auth([1]);
        $especialidad = Especialidad::buscar($_GET['id']);
        require_once 'app/views/especialidades/editar.php';
    }

    public function actualizar()
    {
        $this->auth([1]);
        Especialidad::actualizar($_POST['id'], $_POST['nombre']);
        header("Location: index.php?c=especialidades&a=index");
        exit;
    }

    public function eliminar()
    {
        $this->auth([1]);
        Especialidad::eliminar($_GET['id']);
        header("Location: index.php?c=especialidades&a=index");
        exit;
    }
}
