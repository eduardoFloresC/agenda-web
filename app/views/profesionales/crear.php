<?php
require_once 'app/views/layout/header.php'; ?>
<h2>Alta de Profesional</h2>

<div class="form-box">
    <form method="POST" action="index.php?c=profesionales&a=guardar">

        <label>Nombre</label><br>
        <input type="text" name="nombre" required><br><br>

        <label>Especialidad</label><br>
        <select name="especialidad_id" required>
            <option value="">Seleccione especialidad</option>
            <?php foreach ($especialidades as $esp): ?>
                <option value="<?= $esp['id'] ?>">
                    <?= $esp['nombre'] ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Duración del turno (min)</label><br>
        <input type="number" name="duracion_turno" value="60"><br><br>

        <!-- usuario_id lo dejamos opcional por ahora -->
        <!-- opcional -->
        <input type="hidden" name="usuario_id" value="<?= $_SESSION['usuario_id'] ?? '' ?>">

        <button class="btn" type="submit">Guardar</button>
    </form>
</div>
<a class="btn btn-secondary" href="index.php?c=admin&a=dashboard">⬅ Volver</a>

<?php require_once 'app/views/layout/footer.php'; ?>