<div class="encabezado">
    <div>
        <p class="ubicacion">Sede <?= e($actor['sede']) ?></p>
        <h1><?= $actor['rol'] === 'empacador' ? 'Revisar repartos' : 'Repartos registrados' ?></h1>
    </div>
    <?php if ($actor['rol'] === 'recolector'): ?>
        <a class="boton" href="?vista=nueva">Registrar reparto</a>
    <?php endif ?>
</div>
<?php if ($olas === []): ?>
    <p class="panel">Aún no hay repartos en esta sede.</p>
<?php else: ?>
    <section class="tabla">
        <table>
            <thead><tr><th>Reparto</th><th>Fecha</th><th>Documento</th><th class="numero">Unidades recogidas</th><th>Estado</th><th>Acción</th></tr></thead>
            <tbody>
            <?php foreach ($olas as $fila): ?>
                <tr><td><strong>#<?= e($fila['id']) ?> · <?= e($fila['producto']) ?></strong><small><?= e($fila['autor']) ?></small></td>
                    <td><?= e($fila['fecha']) ?></td><td><?= e($fila['documento']) ?></td>
                    <td class="numero"><?= e($fila['recogidas']) ?></td>
                    <td><span class="estado" data-estado="<?= e($fila['estado']) ?>"><?= e($fila['estado']) ?></span></td>
                    <td><a class="boton secundario" href="?vista=detalle&amp;id=<?= e($fila['id']) ?>"><?= $fila['estado'] === 'En revisión' && $actor['rol'] === 'empacador' ? 'Revisar' : 'Ver detalle' ?></a></td></tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </section>
<?php endif ?>
