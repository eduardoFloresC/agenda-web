<?php 
    $usarTurnosCss = true;
    require_once 'app/views/layout/header.php'; ?>

    <h1>Agenda de Turnos</h1>

    <a class="btn" href="index.php?c=turnos&a=crear">➕ Nuevo turno</a>

    <form method="GET" action="index.php" style="margin-bottom:20px;">
        <input type="hidden" name="c" value="turnos">
        <input type="hidden" name="a" value="agenda">

        <label>
            Fecha:
            <input type="date" name="fecha" value="<?= $_GET['fecha'] ?? '' ?>">
        </label>

        <?php if (in_array($_SESSION['rol_id'], [1, 2])): ?>
            <label>
                Profesional:
                <select name="profesional_id">
                    <option value="">Todos</option>
                    <?php foreach ($profesionales as $p): ?>
                        <option value="<?= $p['id'] ?>"
                            <?= ($_GET['profesional_id'] ?? '') == $p['id'] ? 'selected' : '' ?>>
                            <?= $p['nombre'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endif; ?>

        <button class="btn btn-tri" type="submit">Filtrar</button>
    </form>

    <?php if (empty($turnos)) : ?>
        <p>No hay turnos para los filtros seleccionados.</p>
    <?php else : ?>

        <table class="table">
            <tr>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Cliente</th>
                <th>Teléfono</th>
                <th>Estado</th>
                <th>Cambiar estado</th>
                <th>Asignar profesional</th>
            </tr>

            <?php foreach ($turnos as $turno) : ?>
                <tr>
                    <td><?= $turno['fecha'] ?></td>
                    <td><?= $turno['hora'] ?></td>
                    <td><?= htmlspecialchars($turno['paciente_nombre'] ?? '') ?></td>
                    <td><?= htmlspecialchars($turno['paciente_dni'] ?? '') ?></td>
                    <td><?= ucfirst($turno['estado']) ?></td>

                    <td>
                        <form method="POST" action="index.php?c=turnos&a=cambiarEstado">
                            <input type="hidden" name="id" value="<?= $turno['id'] ?>">

                            <select name="estado">
                                <option value="confirmado">Confirmado</option>
                                <option value="cancelado">Cancelado</option>
                                <option value="reprogramado">Reprogramado</option>
                            </select>

                            <button class="btn btn-tri" type="submit">Cambiar</button>
                        </form>
                    </td>

                    <td>
                        <form method="POST" action="index.php?c=turnos&a=asignarProfesional">
                            <input type="hidden" name="turno_id" value="<?= $turno['id'] ?>">

                            <select name="profesional_id">
                                <option value="">Sin asignar</option>
                                <?php foreach ($profesionales as $p): ?>
                                    <option value="<?= $p['id'] ?>"
                                        <?= $turno['profesional_id'] == $p['id'] ? 'selected' : '' ?>>
                                        <?= $p['nombre'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button class="btn btn-tri" type="submit">Asignar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

    <?php endif; ?>

    <a class="btn btn-secondary" href="index.php?c=admin&a=dashboard">⬅ Volver</a>

<?php require_once 'app/views/layout/footer.php'; ?>