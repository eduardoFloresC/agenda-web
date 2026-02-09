<?php require_once 'app/views/layout/header.php'; ?>

<h1>Profesionales</h1>

<a class="btn btn-primary" href="index.php?c=profesionales&a=crear">➕ Nuevo profesional</a>

<table class="table">
    <tr>
        <th>Nombre</th>
        <th>Especialidad</th>
        <th>Duración</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($profesionales as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td><?= $p['especialidad_nombre'] ?></td>
            <td><?= $p['duracion_turno'] ?> min</td>
            <td>
                <a class="btn btn-secondary"
                   href="index.php?c=profesionales&a=editar&id=<?= $p['id'] ?>">
                   Editar
                </a>
                <a class="btn btn-danger"
                   href="index.php?c=profesionales&a=desactivar&id=<?= $p['id'] ?>"
                   onclick="return confirm('¿Desactivar profesional?')">Eliminar
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<a class="btn btn-secondary" href="index.php?c=admin&a=dashboard">⬅ Volver</a>

<?php require_once 'app/views/layout/footer.php'; ?>