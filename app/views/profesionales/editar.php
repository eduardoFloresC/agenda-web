<?php require_once 'app/views/layout/header.php'; ?>

<h2>Editar profesional</h2>

<div class="form-box">
    <form method="POST" action="index.php?c=profesionales&a=actualizar">

        <input type="hidden" name="id" value="<?= $profesional['id'] ?>">

        <label>Nombre</label>
        <input
            type="text"
            name="nombre"
            value="<?= htmlspecialchars($profesional['nombre']) ?>"
            required>

        <label>Especialidad</label>
        <select name="especialidad_id" required>
            <?php foreach ($especialidades as $e): ?>
                <option
                    value="<?= $e['id'] ?>"
                    <?= $e['id'] == $profesional['especialidad_id'] ? 'selected' : '' ?>>
                    <?= $e['nombre'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Duración del turno (minutos)</label>
        <input
            type="number"
            name="duracion_turno"
            value="<?= $profesional['duracion_turno'] ?>"
            min="5"
            required>

        <button class="btn">Guardar cambios</button>
        <a class="btn btn-secondary" href="index.php?c=profesionales&a=index">
            Cancelar
        </a>

    </form>
    <!-- <a class="btn btn-secondary" href="index.php?c=profesionales&a=index">⬅ Volver</a> -->
</div>

<?php require_once 'app/views/layout/footer.php'; ?>