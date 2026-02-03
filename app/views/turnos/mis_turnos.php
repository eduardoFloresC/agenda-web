<h2>Mis turnos</h2>

<?php if (empty($turnos)): ?>
    <p>No tenés turnos asignados.</p>
<?php else: ?>
    <table border="1" cellpadding="6">
        <tr>
            <th>Hora</th>
            <th>Cliente</th>
            <th>Teléfono</th>
            <th>Estado</th>
        </tr>

        <?php foreach ($turnos as $t): ?>
            <tr>
                <td><?= $t['hora'] ?></td>
                <td><?= htmlspecialchars($t['cliente']) ?></td>
                <td><?= htmlspecialchars($t['telefono']) ?></td>
                <td><?= ucfirst($t['estado']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<a href="index.php?c=profesional&a=dashboard">⬅ Volver</a>
