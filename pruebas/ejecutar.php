<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/ClienteWeb.php';
require __DIR__ . '/BasePruebas.php';
require __DIR__ . '/repartos.php';
require __DIR__ . '/escenarios.php';

try {
    $base = new BasePruebas();
    // La cuenta temporal existe solo en la base de pruebas.
    $marca = 'prueba_' . bin2hex(random_bytes(6));
    $base->pdo->prepare('UPDATE cuentas SET usuario=? WHERE id=4')->execute([$marca]);
    try {
        ob_start();
        new ClienteWeb(8233, $marca);
        new ClienteWeb(8234, $marca);
    } finally {
        ob_end_clean();
        $base->pdo->exec("UPDATE cuentas SET usuario='auditoria_centro' WHERE id=4");
    }
    $casos = escenarios($base);
    $filtro = array_values(array_diff(array_slice($argv, 1), ['--guardar']));
    if ($filtro !== []) {
        $nombre = $filtro[0];
        $casos = [$nombre => $casos[$nombre] ?? throw new RuntimeException('Caso de prueba desconocido.')];
    }
    $fallos = 0;
    foreach ($casos as $nombre => $prueba) {
        ob_start();
        echo $nombre, ' | MySQL ', $base->pdo->getAttribute(PDO::ATTR_SERVER_VERSION), PHP_EOL;
        try {
            $prueba();
            echo "RESULTADO | Correcto\n";
        } catch (Throwable $error) {
            $fallos++;
            echo 'RESULTADO | Falló | ', $error->getMessage(), PHP_EOL;
        }
        $salida = ob_get_clean();
        echo $salida, PHP_EOL;
        if (in_array('--guardar', $argv, true) && str_contains($salida, 'RESULTADO | Correcto')) {
            $carpeta = __DIR__ . '/../evidencias/' . $nombre;
            if (!is_dir($carpeta)) {
                mkdir($carpeta, 0777, true);
            }
            file_put_contents($carpeta . '/salida.txt', $salida);
        }
    }
    exit($fallos ? 1 : 0);
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
