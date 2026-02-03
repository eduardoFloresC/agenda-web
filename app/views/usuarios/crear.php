<h1>Crear usuario</h1>

<form method="POST" action="index.php?c=usuarios&a=guardar">

    <input type="text" name="nombre" placeholder="Nombre" required><br><br>

    <input type="email" name="email" placeholder="Email" required><br><br>

    <input type="password" name="password" placeholder="Password" required><br><br>

    <select name="rol_id" required>
        <option value="">Rol</option>
        <option value="2">Secretaria</option>
        <option value="3">Profesional</option>
        <option value="4">Paciente</option>
    </select><br><br>

    <button type="submit">Guardar</button>
</form>

<br>
<a href="index.php?c=usuarios&a=index">⬅ Volver</a>
