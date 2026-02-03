<?php

require_once 'BaseController.php';

class SecretariaController extends BaseController
{
    public function dashboard()
    {
        $this->auth([2]);
        require_once 'app/views/secretaria/dashboard.php';
    }
}
