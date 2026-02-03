<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel Admin</title>
    <link rel="stylesheet" href="public/css/admin.css">
</head>

<body>

    <h1>Panel de Administración</h1>

    <p>Bienvenido al sistema de agenda</p>

    <div class="cards">
        <div class="card">
            <h3>Turnos de hoy</h3>
            <p><?= $turnosHoy ?></p>
        </div>

        <div class="card">
            <h3>Profesionales</h3>
            <p><?= $profesionales ?></p>
        </div>

        <div class="card">
            <h3>Pacientes</h3>
            <p><?= $pacientes ?></p>
        </div>
    </div>

    <hr>

    <div class="acciones">
        <a href="index.php?c=turnos&a=agenda">
            Agenda de turnos
        </a>|
        <a href="index.php?c=usuarios&a=index">➕ Usuarios</a> |
        <a href="index.php?c=turnos&a=crear">➕ Nuevo turno</a>
        <a href="index.php?c=profesionales&a=crear">➕ Nuevo profesional</a>
    </div>
    <a href="index.php?c=auth&a=logout">Cerrar sesión</a>
</body>

</html>