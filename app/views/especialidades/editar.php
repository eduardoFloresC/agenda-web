<?php require_once 'app/views/layout/header.php'; ?>

<h2>Editar especialidad</h2>

<div class="form-box">
    <form method="POST" action="index.php?c=especialidades&a=actualizar">
        <input type="hidden" name="id" value="<?= $especialidad['id'] ?>">
        <input type="text" name="nombre" value="<?= $especialidad['nombre'] ?>" required>
        <button class="btn">Guardar cambios</button>
    </form>
</div>
<a class="btn btn-secondary" href="index.php?c=especialidades&a=index">⬅ Volver</a>

<?php require_once 'app/views/layout/footer.php'; ?>