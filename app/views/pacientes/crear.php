<?php require_once 'app/views/layout/header.php'; ?>

<h1>Nuevo Paciente</h1>

<div class="form-box">
    <form method="POST" action="index.php?c=pacientes&a=guardar">

        <label>DNI *</label>
        <input type="text" name="dni" required>

        <label>Nombre completo *</label>
        <input type="text" name="nombre" required>

        <label>Teléfono</label>
        <input type="text" name="telefono">

        <label>Email</label>
        <input type="email" name="email">

        <br>
        <button type="submit" class="btn">Guardar paciente</button>
        <a class="btn btn-secondary" href="index.php?c=pacientes&a=index">
            ← Volver
        </a>
    </form>
</div>

<?php require_once 'app/views/layout/footer.php'; ?>