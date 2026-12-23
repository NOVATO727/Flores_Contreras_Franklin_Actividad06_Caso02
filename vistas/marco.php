<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reparto de útiles</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header class="cabecera">
    <div class="barra">
        <a class="marca" href="./">Reparto de útiles</a>
        <?php if (isset($actor)): ?>
            <span class="identidad"><?= e($actor['nombre']) ?> · <?= e($actor['sede']) ?></span>
            <form method="post" action="./">
                <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
                <button class="boton tenue" name="accion" value="salir">Cerrar sesión</button>
            </form>
        <?php endif ?>
    </div>
</header>
<main class="contenido">
    <?php require __DIR__ . '/' . $pantalla . '.php'; ?>
</main>
</body>
</html>
