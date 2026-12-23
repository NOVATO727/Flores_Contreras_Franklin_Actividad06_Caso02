<?php
declare(strict_types=1);

use App\ErrorCaso;

function configuracion(): array
{
    $config = require __DIR__ . '/../config/ejemplo.php';
    $local = __DIR__ . '/../config/local.php';
    return is_file($local) ? array_replace($config, require $local) : $config;
}

function conectar(array $config): PDO
{
    return new PDO(
        "mysql:host=127.0.0.1;port={$config['puerto']};dbname={$config['base']};charset=utf8mb4",
        $config['usuario'],
        $config['clave'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
}

function e(string|int|null $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function vista(string $pantalla, array $datos = []): void
{
    extract($datos, EXTR_SKIP);
    require __DIR__ . '/../vistas/marco.php';
}

function entero(mixed $dato, string $campo): int
{
    $valor = filter_var($dato, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
    if ($valor === false) {
        throw new ErrorCaso("Revisa el campo $campo.", 422);
    }
    return $valor;
}

function texto(mixed $dato, int $limite, string $campo): string
{
    $valor = is_string($dato) ? trim($dato) : '';
    if ($valor === '' || !mb_check_encoding($valor, 'UTF-8') || mb_strlen($valor) > $limite) {
        throw new ErrorCaso("Revisa el campo $campo.", 422);
    }
    return $valor;
}

function fecha(mixed $dato): string
{
    $valor = is_string($dato) ? $dato : '';
    if (!preg_match('/\A([0-9]{4})-([0-9]{2})-([0-9]{2})\z/', $valor, $p)
        || (int) $p[1] < 1000 || !checkdate((int) $p[2], (int) $p[3], (int) $p[1])) {
        throw new ErrorCaso('Indica una fecha válida.', 422);
    }
    return $valor;
}
