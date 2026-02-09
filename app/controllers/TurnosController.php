<?php

require_once 'BaseController.php';
require_once 'app/models/Turno.php';

class TurnosController extends BaseController
{
    public function agenda()
    {
        session_start();

        if (!in_array($_SESSION['rol_id'], [1, 2, 3])) {
            die("Acceso denegado");
        }

        require_once 'app/models/Turno.php';
        require_once 'app/models/Profesional.php';

        $fecha = $_GET['fecha'] ?? null;
        $profesionalId = $_GET['profesional_id'] ?? null;

        if ($_SESSION['rol_id'] == 3) {
            // Profesional
            $turnos = Turno::porProfesional($_SESSION['user_id'], $fecha);
        } else {
            // Admin / Secretaria
            $turnos = Turno::filtrados($fecha, $profesionalId);
        }

        $profesionales = Profesional::todos();

        require_once 'app/views/turnos/agenda.php';
    }


    public function misTurnos()
    {
        session_start();

        if ($_SESSION['rol_id'] != 3) {
            die("Acceso denegado");
        }

        require_once 'app/models/Turno.php';

        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        $turnos = Turno::porUsuarioProfesional($_SESSION['user_id'], $fecha);

        require_once 'app/views/turnos/mis_turnos.php';
    }

    public function crear()
    {
        session_start();

        if (!isset($_SESSION['rol_id']) || !in_array($_SESSION['rol_id'], [1, 2])) {
            die("Acceso denegado");
        }

        require_once 'app/models/Profesional.php';
        $profesionales = Profesional::todos();

        require_once 'app/views/turnos/crear.php';
    }

    public function guardar()
    {
        session_start();

        if (!isset($_SESSION['rol_id']) || !in_array($_SESSION['rol_id'], [1, 2])) {
            die("Acceso denegado");
        }

        if (
            empty($_POST['paciente_id']) ||
            empty($_POST['profesional_id']) ||
            empty($_POST['fecha']) ||
            empty($_POST['hora'])
        ) {
            die("Faltan datos");
        }

        require_once 'app/models/Turno.php';

        Turno::crear([
            'paciente_id'    => $_POST['paciente_id'],
            'profesional_id' => $_POST['profesional_id'],
            'fecha'          => $_POST['fecha'],
            'hora'           => $_POST['hora']
        ]);

        header("Location: index.php?c=turnos&a=agenda");
        exit;
    }

    public function cambiarEstado()
    {
        session_start();
        if (!in_array($_SESSION['rol_id'], [1, 2])) {
            die("Acceso denegado");
        }

        require_once 'app/models/Turno.php';
        Turno::cambiarEstado($_POST['id'], $_POST['estado']);

        header("Location: index.php?c=turnos&a=agenda");
    }

    public function asignarProfesional()
    {
        session_start();
        if (!in_array($_SESSION['rol_id'], [1, 2])) {
            die("Acceso denegado");
        }

        require_once 'app/models/Turno.php';
        Turno::asignarProfesional($_POST['turno_id'], $_POST['profesional_id']);

        header("Location: index.php?c=turnos&a=agenda");
    }

    public function buscarPaciente()
    {
        session_start();

        if (!in_array($_SESSION['rol_id'], [1, 2])) {
            die("Acceso denegado");
        }

        require_once 'app/models/Paciente.php';

        $dni = $_GET['dni'];
        $paciente = Paciente::buscarPorDni($dni);

        require_once 'app/views/turnos/resultado_paciente.php';
    }
}
