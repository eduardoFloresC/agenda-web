<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin</title>
    <link rel="stylesheet" href="public/css/admin.css">
</head>

<body>

<div class="admin-container">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="logo">
            <h2>Agenda</h2>
        </div>

        <nav>
            <a href="index.php?c=admin&a=dashboard">🏠 Dashboard</a>
            <a href="index.php?c=turnos&a=agenda">📅 Turnos</a>
            <a href="index.php?c=profesionales&a=index">👨‍⚕️ Profesionales</a>
            <a href="index.php?c=especialidades&a=index">🧠 Especialidades</a>
            <a href="index.php?c=usuarios&a=index">👥 Usuarios</a>
            <a class="logout" href="index.php?c=auth&a=logout">🚪 Salir</a>
        </nav>
    </aside>

    <!-- MAIN -->
    <main class="admin-main">

        <!-- HEADER -->
        <header class="admin-header">
            <h1>Panel de Administración</h1>
            <p>Bienvenido al sistema de agenda</p>
        </header>

        <!-- CONTENIDO -->
        <section class="admin-content">

            <!-- CARDS (igual que antes) -->
            <section class="cards">
                <div class="card">
                    <h3>📅 Turnos hoy</h3>
                    <p><?= $turnosHoy ?></p>
                </div>

                <div class="card">
                    <h3>👨‍⚕️ Profesionales</h3>
                    <p><?= $profesionales ?></p>
                </div>

                <div class="card">
                    <h3>🧑‍🤝‍🧑 Pacientes</h3>
                    <p><?= $pacientes ?></p>
                </div>
            </section>

            <!-- MÓDULOS -->
            <section class="modulos">
                <h2>Gestión</h2>

                <div class="acciones-grid">
                    <a class="btn" href="index.php?c=turnos&a=agenda">📅 Agenda de turnos</a>
                    <a class="btn" href="index.php?c=turnos&a=crear">➕ Nuevo turno</a>
                    <a class="btn" href="index.php?c=profesionales&a=index">👨‍⚕️ Profesionales</a>
                    <a class="btn" href="index.php?c=especialidades&a=index">🧠 Especialidades</a>
                    <a class="btn" href="index.php?c=usuarios&a=index">👥 Usuarios</a>
                    <a class="btn" href="index.php?c=pacientes&a=index">👥 Pacientes</a>
                </div>
            </section>

        </section>
    </main>

</div>

</body>
</html>