<a class="regreso" href="./">← Ver repartos</a>
<h1>Registrar reparto</h1>
<form method="post" action="./" class="panel campos">
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
    <div class="columnas">
        <label>Producto
            <select name="referencia" required>
                <?php foreach ($productos as $item): ?>
                    <option value="<?= e($item['referencia']) ?>"><?= e($item['nombre']) ?> (<?= e($item['unidades']) ?> disponibles)</option>
                <?php endforeach ?>
            </select>
        </label>
        <label>Fecha del reparto<input type="date" name="fecha" value="<?= e(date('Y-m-d')) ?>" required></label>
        <label>Documento<input name="documento" maxlength="100" required></label>
        <label>Unidades recogidas<input name="recogidas" type="number" min="1" required></label>
    </div>
    <?php $seleccionados = []; require __DIR__ . '/pedidos.php'; ?>
    <button class="boton" name="accion" value="enviar">Enviar a revisión</button>
</form>
