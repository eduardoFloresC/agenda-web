<?php require_once 'app/views/layout/header.php'; ?>

<h1>Editar Paciente</h1>

<div class="form-box">
    <form method="POST" action="index.php?c=pacientes&a=actualizar">

        <input type="hidden" name="id" value="<?= $paciente['id'] ?>">

        <label>DNI *</label>
        <input type="text" name="dni" value="<?= htmlspecialchars($paciente['dni']) ?>" required>

        <label>Nombre completo *</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($paciente['nombre']) ?>" required>

        <label>Teléfono</label>
        <input type="text" name="telefono" value="<?= htmlspecialchars($paciente['telefono']) ?>">

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($paciente['email']) ?>">

        <br>
        <button type="submit" class="btn">Guardar cambios</button>
        <a class="btn btn-secondary" href="index.php?c=pacientes&a=index">
            ← Volver
        </a>
    </form>
</div>

<?php require_once 'app/views/layout/footer.php'; ?>