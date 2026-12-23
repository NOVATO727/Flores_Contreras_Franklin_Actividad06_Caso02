<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/vendor/autoload.php';

try {
    $config = configuracion();
    $sede = entero($argv[1] ?? '1', 'sede');
    $auditor = match ($sede) {
        1 => 4,
        2 => 7,
        default => throw new InvalidArgumentException('Usa 1 para Centro o 2 para Sur.'),
    };
    $desde = isset($argv[2]) ? fecha($argv[2]) : null;
    $hasta = isset($argv[3]) ? fecha($argv[3]) : null;
    if ($desde !== null && $hasta !== null && $desde > $hasta) {
        throw new InvalidArgumentException('La fecha inicial debe ser anterior o igual a la final.');
    }
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db = new mysqli('127.0.0.1', getenv('REPARTO_LECTURA_USUARIO') ?: 'reparto02_lectura',
        getenv('REPARTO_LECTURA_CLAVE') ?: 'Reparto02-lectura-local!', $config['base'], $config['puerto']);
    $db->set_charset('utf8mb4');
    $consulta = $db->prepare('CALL resumen_reparto(?,?,?,?)');
    $consulta->bind_param('iiss', $auditor, $sede, $desde, $hasta);
    $consulta->execute();
    $filas = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
    echo "Sede | Fecha | Ola | Pedido | Demanda | Entregadas | Pendientes\n";
    foreach ($filas as $fila) {
        echo implode(' | ', $fila), PHP_EOL;
    }
    printf("Total | %d | %d | %d\n", array_sum(array_column($filas,'demanda')),
        array_sum(array_column($filas,'unidades')), array_sum(array_column($filas,'faltantes')));
    $consulta->close();
    $db->close();
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
