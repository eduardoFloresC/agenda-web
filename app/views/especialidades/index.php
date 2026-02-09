<?php require_once 'app/views/layout/header.php'; ?>

<h2>Especialidades</h2>

<div class="form-box">
    <form method="POST" action="index.php?c=especialidades&a=crear">
        <label>Nombre de la especialidad</label>
        <input type="text" name="nombre" required>
        <br><br>
        <button class="btn">Agregar</button>
    </form>
</div>

<table class="table">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($especialidades as $e): ?>
        <tr>
            <td><?= $e['id'] ?></td>
            <td><?= $e['nombre'] ?></td>
            <td class="actions">
                <a class="btn btn-secondary"
                   href="index.php?c=especialidades&a=editar&id=<?= $e['id'] ?>">
                   Editar
                </a>
                <a class="btn btn-danger"
                   href="index.php?c=especialidades&a=eliminar&id=<?= $e['id'] ?>"
                   onclick="return confirm('¿Eliminar especialidad?')">
                   Eliminar
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<a class="btn btn-secondary" href="index.php?c=admin&a=dashboard">⬅ Volver</a>

<?php require_once 'app/views/layout/footer.php'; ?>