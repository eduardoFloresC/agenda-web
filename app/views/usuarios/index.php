<?php require_once 'app/views/layout/header.php'; ?>

<h1>Usuarios</h1>


<a class="btn" href="index.php?c=usuarios&a=crear">➕ Crear usuario</a>
<table class="table">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Rol</th>
    </tr>

    <?php foreach ($usuarios as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= $u['nombre'] ?></td>
            <td><?= $u['email'] ?></td>
            <td><?= $u['rol_id'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<a class="btn btn-secondary" href="index.php?c=admin&a=dashboard">⬅ Volver</a>

<?php require_once 'app/views/layout/footer.php'; ?>