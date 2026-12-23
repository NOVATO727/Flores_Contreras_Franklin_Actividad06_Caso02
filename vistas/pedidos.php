<fieldset>
    <legend>Pedidos pendientes</legend>
    <?php if ($pedidos === []): ?><p>Por ahora no hay pedidos pendientes.</p><?php endif ?>
    <?php foreach ($pedidos as $pedido): ?>
        <label class="seleccion">
            <input type="checkbox" name="pedidos[]" value="<?= e($pedido['id']) ?>" <?= in_array((int) $pedido['id'], $seleccionados, true) ? 'checked' : '' ?>>
            <span><?= e($pedido['codigo']) ?> · <?= e($pedido['referencia']) ?> · <?= e($pedido['demanda']) ?> pendientes</span>
        </label>
    <?php endforeach ?>
</fieldset>
