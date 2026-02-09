<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>

    <link rel="stylesheet" href="/public/css/admin.css">
    <!-- si usás iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="admin-container">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <h2 class="logo">Admin</h2>

        <nav>
            <a href="/admin/dashboard"><i class="fa fa-chart-line"></i> Dashboard</a>
            <a href="/admin/turnos"><i class="fa fa-calendar"></i> Turnos</a>
            <a href="/admin/especialidades"><i class="fa fa-stethoscope"></i> Especialidades</a>
            <a href="/admin/profesionales"><i class="fa fa-user-md"></i> Profesionales</a>
            <a href="/logout"><i class="fa fa-sign-out-alt"></i> Salir</a>
        </nav>
    </aside>

    <!-- CONTENIDO -->
    <main class="admin-main">

        <header class="admin-header">
            <span>Panel de administración</span>
        </header>

        <section class="admin-content">
            <?= $content ?>
        </section>

    </main>

</div>

</body>
</html>