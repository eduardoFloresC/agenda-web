<?php require_once 'app/views/layout/header.php'; ?>

<h2>Turnos</h2>

<table class="table">
    <tr>
        <th>Fecha</th>
        <th>Hora</th>
        <th>Cliente</th>
        <th>Teléfono</th>
        <th>Estado</th>
    </tr>

    <?php if (empty($turnos)): ?>
        <tr>
            <td colspan="5">No hay turnos cargados</td>
        </tr>
    <?php endif; ?>

    <?php foreach ($turnos as $t): ?>
        <tr>
            <td><?= htmlspecialchars($t['fecha']) ?></td>
            <td><?= htmlspecialchars($t['hora']) ?></td>
            <td><?= htmlspecialchars($t['cliente']) ?></td>
            <td><?= htmlspecialchars($t['telefono']) ?></td>
            <td><?= htmlspecialchars($t['estado']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once 'app/views/layout/footer.php'; ?>
