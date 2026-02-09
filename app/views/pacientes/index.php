<?php require_once 'app/views/layout/header.php'; ?>

<h1>Pacientes</h1>

<a class="btn" href="index.php?c=pacientes&a=crear">➕ Nuevo paciente</a>

<table class="table">
    <tr>
        <th>DNI</th>
        <th>Nombre</th>
        <th>Teléfono</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($pacientes as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['dni']) ?></td>
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td><?= htmlspecialchars($p['telefono']) ?></td>
            <td class="actions">
                <a href="index.php?c=pacientes&a=editar&id=<?= $p['id'] ?>">✏️</a>
                <a href="index.php?c=pacientes&a=eliminar&id=<?= $p['id'] ?>"
                   onclick="return confirm('¿Eliminar paciente?')">❌</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<a class="btn btn-secondary" href="index.php?c=admin&a=dashboard">← Volver</a>

<?php require_once 'app/views/layout/footer.php'; ?>