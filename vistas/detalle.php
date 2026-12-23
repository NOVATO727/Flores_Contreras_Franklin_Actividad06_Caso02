<?php $actual = $versiones[0]; ?>
<a class="regreso" href="?vista=olas">← Ver repartos</a>
<div class="encabezado">
    <div>
        <p class="ubicacion">Sede <?= e($actor['sede']) ?> · <?= e($ola['fecha']) ?></p>
        <h1>Reparto #<?= e($ola['id']) ?> · <?= e($producto['nombre']) ?></h1>
        <p>Documento <?= e($actual['documento']) ?> · Registrado por <?= e($actual['autor']) ?></p>
    </div>
    <span class="estado" data-estado="<?= e($ola['estado']) ?>"><?= e($ola['estado']) ?></span>
</div>
<dl class="indicadores">
    <div><dt>Unidades recogidas</dt><dd><?= e($actual['recogidas']) ?></dd></div>
    <div><dt>Versión del documento</dt><dd><?= e($actual['version']) ?></dd></div>
    <div><dt><?= $recibo ? 'Stock tras el reparto' : 'Stock disponible' ?></dt>
        <dd><?= e($recibo['stock_final'] ?? $producto['unidades']) ?></dd></div>
</dl>
<?php if ($recibo): ?>
    <h2>Comprobante #<?= e($recibo['ola_id']) ?></h2>
    <p><?= e($recibo['unidades']) ?> unidades entregadas por <?= e($recibo['actor']) ?>
        el <?= e(substr($recibo['fecha'], 0, 19)) ?>.</p>
    <div class="tabla">
        <table>
            <thead><tr><th>Pedido</th><th class="numero">Solicitadas</th><th class="numero">Entregadas</th><th class="numero">Pendientes</th></tr></thead>
            <tbody>
            <?php foreach ($reparto as $fila): ?>
                <tr><td><?= e($fila['codigo']) ?></td><td class="numero"><?= e($fila['demanda']) ?></td>
                    <td class="numero"><?= e($fila['unidades']) ?></td><td class="numero"><?= e($fila['faltantes']) ?></td></tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
<?php if ($ola['estado'] === 'En revisión' && $actor['rol'] === 'empacador' && (int) $actor['id'] !== (int) $ola['autor_id']): ?>
    <?php require __DIR__ . '/revision.php'; ?>
<?php endif ?>
<?php if (isset($pedidos)): ?>
    <form class="panel campos bloque" method="post" action="./">
        <h2>Corregir y reenviar</h2>
        <?php require __DIR__ . '/datos-ola.php'; ?>
        <div class="columnas">
            <label>Documento corregido<input name="documento" value="<?= e($actual['documento']) ?>" maxlength="100" required></label>
            <label>Unidades recogidas<input name="recogidas" type="number" min="1" value="<?= e($actual['recogidas']) ?>" required></label>
        </div>
        <?php $seleccionados = array_map('intval', array_column($actual['pedidos'], 'id')); require __DIR__ . '/pedidos.php'; ?>
        <button class="boton" name="accion" value="reenviar">Enviar nueva versión</button>
    </form>
<?php endif ?>
<section class="bloque">
    <h2>Documentos y pedidos</h2>
    <?php foreach ($versiones as $version): ?>
        <details class="panel documento" <?= $version['version'] === $actual['version'] ? 'open' : '' ?>>
            <summary>Versión <?= e($version['version']) ?> · <?= e($version['documento']) ?></summary>
            <p><?= e($version['recogidas']) ?> unidades recogidas · <?= e($version['autor']) ?> · <?= e(substr($version['registrada_en'], 0, 19)) ?></p>
            <div class="tabla">
                <table>
                    <thead><tr><th>Pedido</th><th>Prioridad</th><th>Fecha y hora</th><th class="numero">Cantidad original</th></tr></thead>
                    <tbody>
                    <?php foreach ($version['pedidos'] as $pedido): ?>
                        <tr><td><?= e($pedido['codigo']) ?></td><td><?= e($pedido['prioridad']) ?></td>
                            <td><?= e(substr($pedido['registrado_en'], 0, 19)) ?></td><td class="numero"><?= e($pedido['solicitadas']) ?></td></tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </details>
    <?php endforeach ?>
</section>
<section class="bloque">
    <h2>Historial</h2>
    <?php if ($historial === []): ?><p class="panel">Aún no hay movimientos registrados.</p><?php else: ?>
        <div class="tabla">
            <table>
                <thead><tr><th>Acción</th><th>Responsable</th><th>Fecha y hora</th><th>Versión</th><th>Motivo</th></tr></thead>
                <tbody>
                <?php foreach ($historial as $mov): ?>
                    <tr><td><?= e($mov['accion']) ?></td><td><?= e($mov['actor']) ?></td>
                        <td><?= e(substr($mov['fecha'], 0, 19)) ?></td><td><?= e($mov['version_documento']) ?></td>
                        <td><?= e($mov['motivo'] ?? '—') ?></td></tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</section>
