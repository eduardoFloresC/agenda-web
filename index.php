<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// session_start();

require_once 'app/config/database.php';

$controller = $_GET['c'] ?? 'auth';
$action     = $_GET['a'] ?? 'login';

$controllerName = ucfirst($controller) . 'Controller';
require_once "app/controllers/$controllerName.php";

$ctrl = new $controllerName();
$ctrl->$action();
