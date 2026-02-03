<h2>Alta de Profesional</h2>

<form method="POST" action="index.php?c=profesionales&a=guardar">

    <label>Nombre</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Especialidad</label><br>
    <input type="text" name="especialidad"><br><br>

    <label>Duración del turno (min)</label><br>
    <input type="number" name="duracion_turno" value="60"><br><br>

    <!-- usuario_id lo dejamos opcional por ahora -->
    <input type="hidden" name="usuario_id" value="">

    <button type="submit">Guardar</button>
</form>

<a href="index.php?c=admin&a=dashboard">⬅ Volver</a>
