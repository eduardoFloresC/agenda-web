<?php

require_once 'BaseController.php';
require_once 'app/models/Usuario.php';

class UsuariosController extends BaseController
{
    public function index()
    {
        $this->auth([1]); // solo admin

        $usuarios = Usuario::todos();

        require_once 'app/views/usuarios/index.php';
    }

    public function crear()
    {
        $this->auth([1]);
        require_once 'app/views/usuarios/crear.php';
    }

    public function guardar()
    {
        $this->auth([1]);

        if (empty($_POST)) {
            die("Datos incompletos");
        }

        Usuario::crear($_POST);

        header("Location: index.php?c=usuarios&a=index");
        exit;
    }
}
