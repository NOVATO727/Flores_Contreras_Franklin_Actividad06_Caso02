<?php
declare(strict_types=1);

use App\Controlador;
use App\ErrorCaso;
use App\RepositorioPDO;

require dirname(__DIR__) . '/vendor/autoload.php';

session_name('FRANKREPARTO02');
session_start(['use_strict_mode' => 1, 'cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
$_SESSION['token'] ??= bin2hex(random_bytes(32));
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

try {
    $app = new Controlador(new RepositorioPDO(conectar(configuracion())));
    $app->atender($_SERVER['REQUEST_METHOD'], $_GET, $_POST);
} catch (ErrorCaso $error) {
    http_response_code($error->getCode());
    vista('error', ['actor' => $app->actor ?? null, 'mensaje' => $error->getMessage()]);
} catch (Throwable $error) {
    error_log((string) $error);
    http_response_code(500);
    vista('error', ['actor' => $app->actor ?? null, 'mensaje' => 'No se pudo completar la operación. Intenta nuevamente.']);
}
