<section class="columnas bloque">
    <form method="post" action="./" class="panel campos">
        <h2>Confirmar reparto</h2>
        <?php require __DIR__ . '/datos-ola.php'; ?>
        <input type="hidden" name="clave" value="<?= e($clave) ?>">
        <input type="hidden" name="recogidas" value="<?= e($actual['recogidas']) ?>">
        <p>Se repartirán <?= e($actual['recogidas']) ?> unidades según prioridad, hora de registro y código.</p>
        <button class="boton" name="accion" value="confirmar">Confirmar reparto</button>
    </form>
    <form method="post" action="./" class="panel campos">
        <h2>Devolver al recolector</h2>
        <?php require __DIR__ . '/datos-ola.php'; ?>
        <label>Motivo de devolución<textarea name="motivo" maxlength="200" required rows="2"></textarea></label>
        <button class="boton secundario" name="accion" value="devolver">Devolver para corregir</button>
    </form>
</section>
