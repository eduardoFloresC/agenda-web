<h1>Usuarios</h1>

<a href="index.php?c=admin&a=dashboard">⬅ Volver</a>

<a href="index.php?c=usuarios&a=crear">➕ Crear usuario</a>
<table border="1" cellpadding="8">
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
