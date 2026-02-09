<?php require_once 'app/views/layout/header.php'; ?>

<?php if ($paciente): ?>

    <h2>Paciente encontrado</h2>

    <p><strong>Nombre:</strong> <?= $paciente['nombre'] ?></p>
    <p><strong>Teléfono:</strong> <?= $paciente['telefono'] ?></p>

    <div class="form-box">
        <form method="POST" action="index.php?c=turnos&a=guardar">
            <input type="hidden" name="paciente_id" value="<?= $paciente['id'] ?>">

            <label>Fecha</label>
            <input type="date" name="fecha" required>

            <label>Hora</label>
            <input type="time" name="hora" required>

            <button class="btn">Asignar turno</button>
        </form>
    </div>
<?php else: ?>

    <h2>Paciente no encontrado</h2>

    <a class="btn" href="index.php?c=pacientes&a=crear&dni=<?= $dni ?>">
        ➕ Dar de alta paciente
    </a>

<?php endif; ?>

<a class="btn btn-secondary" href="index.php?c=turnos&a=crear">⬅ Volver</a>

<?php require_once 'app/views/layout/footer.php'; ?>