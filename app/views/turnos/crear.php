<h1>Nuevo Turno</h1>

<form method="POST" action="index.php?c=turnos&a=guardar">
    <label>Cliente</label><br>
    <input type="text" name="cliente" required><br><br>

    <label>Teléfono</label><br>
    <input type="text" name="telefono" required><br><br>

    <label>Fecha</label><br>
    <input type="date" name="fecha" required><br><br>

    <label>Hora</label><br>
    <input type="time" name="hora" required><br><br>

    <button type="submit">Guardar turno</button>
</form>

<br>
<a href="index.php?c=turnos&a=agenda">← Volver a agenda</a>
