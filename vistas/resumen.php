<div class="encabezado">
    <div><p class="ubicacion">Auditoría · Sede <?= e($actor['sede']) ?></p><h1>Resumen de reparto</h1>
        <p>Unidades entregadas y pendientes por pedido.</p></div>
    <a class="boton secundario" href="<?= e($csv) ?>">Descargar CSV</a>
</div>
<form class="panel filtros" method="get" action="./">
    <input type="hidden" name="vista" value="resumen">
    <label>Desde<input type="date" name="desde" value="<?= e($desde) ?>"></label>
    <label>Hasta<input type="date" name="hasta" value="<?= e($hasta) ?>"></label>
    <button class="boton">Aplicar filtros</button>
    <a class="regreso" href="?vista=resumen">Limpiar</a>
</form>
<dl class="indicadores">
    <div><dt>Unidades solicitadas</dt><dd><?= e($totales['demanda']) ?></dd></div>
    <div><dt>Unidades entregadas</dt><dd><?= e($totales['unidades']) ?></dd></div>
    <div><dt>Unidades pendientes</dt><dd><?= e($totales['faltantes']) ?></dd></div>
</dl>
<section class="tabla">
    <table>
        <thead><tr><th>Sede</th><th>Fecha del reparto</th><th>Reparto</th><th>Pedido</th><th class="numero">Solicitadas</th><th class="numero">Entregadas</th><th class="numero">Pendientes</th></tr></thead>
        <tbody>
        <?php foreach ($filas as $fila): ?>
            <tr><?php foreach ($fila as $columna => $valor): ?>
                <td class="<?= in_array($columna, ['demanda','unidades','faltantes'], true) ? 'numero' : '' ?>"><?= e($valor) ?></td>
            <?php endforeach ?></tr>
        <?php endforeach ?>
        <?php if ($filas === []): ?><tr><td colspan="7">No hay repartos confirmados para estas fechas.</td></tr><?php endif ?>
        </tbody>
        <tfoot><tr><th colspan="4">Total</th><td class="numero"><?= e($totales['demanda']) ?></td>
            <td class="numero"><?= e($totales['unidades']) ?></td><td class="numero"><?= e($totales['faltantes']) ?></td></tr></tfoot>
    </table>
</section>
