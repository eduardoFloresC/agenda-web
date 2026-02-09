<?php require_once 'app/views/layout/header.php'; ?>

<h1>Nuevo Turno</h1>

<div class="form-box">

    <label>DNI del paciente</label>
    <input type="text" id="dni" placeholder="Ingrese DNI">

    <button type="button" class="btn" id="buscarPaciente">
        Buscar paciente
    </button>

    <div id="resultadoPaciente" style="margin-top:15px;"></div>

    <form method="POST" action="index.php?c=turnos&a=guardar" id="formTurno" style="display:none;">

        <input type="hidden" name="paciente_id" id="paciente_id">

        <label>Profesional</label>
        <select name="profesional_id" required>
            <option value="">Seleccione un profesional</option>
            <?php foreach ($profesionales as $p): ?>
                <option value="<?= $p['id'] ?>">
                    <?= htmlspecialchars($p['nombre']) ?> (<?= $p['especialidad_nombre'] ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label>Fecha</label>
        <input type="date" name="fecha" required>

        <label>Hora</label>
        <input type="time" name="hora" required>

        <button class="btn" type="submit">
            Guardar turno
        </button>
    </form>

</div>

<br>

<a class="btn btn-secondary" href="index.php?c=turnos&a=agenda">
    ← Volver a agenda
</a>

<?php require_once 'app/views/layout/footer.php'; ?>

<script>
    $('#buscarPaciente').on('click', function() {

        const dni = $('#dni').val().trim();

        if (!dni) {
            alert('Ingrese un DNI');
            return;
        }

        $.get('index.php?c=pacientes&a=buscarPorDni', {
            dni
        }, function(data) {

            if (data && data.id) {

                $('#resultadoPaciente').html(
                    `<strong>${data.nombre}</strong><br>
                 DNI: ${data.dni}<br>
                 Tel: ${data.telefono}`
                );

                $('#paciente_id').val(data.id);
                $('#formTurno').show();

            } else {

                $('#resultadoPaciente').html(
                    `Paciente no encontrado.<br>
                 <a class="btn btn-secondary"
                    href="index.php?c=pacientes&a=crear&dni=${dni}">
                    Crear paciente
                 </a>`
                );

                $('#formTurno').hide();
            }
        }, 'json');
    });
</script>