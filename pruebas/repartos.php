<?php
declare(strict_types=1);

function comprobar(bool $ok, string $nombre, mixed $observado = null): void
{
    echo ($ok ? 'OK' : 'FALLO') . " | $nombre";
    if ($observado !== null) {
        echo ' | ' . json_encode($observado, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }
    echo PHP_EOL;
    if (!$ok) {
        throw new RuntimeException($nombre);
    }
}

function formulario(int $recogidas = 15, string $digito = '1', int $version = 1, int $id = 1): array
{
    return ['accion' => 'confirmar', 'id' => $id, 'version' => $version,
        'recogidas' => $recogidas, 'clave' => str_repeat($digito, 32)];
}

function httpEsperado(array $respuesta, int $codigo, string $nombre): void
{
    comprobar($respuesta['codigo'] === $codigo, $nombre, $respuesta['codigo']);
}

function confirmarYVer(ClienteWeb $web, int $recogidas): array
{
    $respuesta = $web->post(formulario($recogidas));
    httpEsperado($respuesta, 303, 'POST Confirmar');
    $recibo = $web->pedir('/' . $respuesta['location']);
    httpEsperado($recibo, 200, 'GET del comprobante');
    comprobar(str_contains($recibo['cuerpo'], 'Comprobante #1'), 'Comprobante visible');
    return $respuesta;
}

function verificarReparto(BasePruebas $base, array $esperadas, array $pendientes, int $stock): void
{
    $estado = $base->estado();
    $reparto = array_column($estado['repartos'], 'unidades', 'codigo');
    $pendiente = array_column($estado['pendientes'], 'unidades', 'codigo');
    comprobar($reparto === $esperadas, 'Unidades entregadas por pedido', $reparto);
    comprobar($pendiente === $pendientes, 'Unidades pendientes por pedido', $pendiente);
    comprobar((int) $estado['stock'][0]['unidades'] === $stock, 'Stock Centro', $estado['stock'][0]['unidades']);
    comprobar($estado['olas'][0]['estado'] === 'Confirmada' && (int) $estado['olas'][0]['version'] === 2, 'Estado y versión', $estado['olas'][0]);
    comprobar(count($estado['confirmaciones']) === 1, 'Una confirmación', count($estado['confirmaciones']));
    comprobar(array_column($estado['movimientos'], 'accion') === ['Confirmar'], 'Un movimiento de confirmación', $estado['movimientos']);
}

function verificarResumen(ClienteWeb $auditor): void
{
    $filtro = '&desde=2026-12-22&hasta=2026-12-22';
    $html = $auditor->pedir('/?vista=resumen' . $filtro);
    httpEsperado($html, 200, 'GET del resumen HTML');
    $reporte = $auditor->pedir('/?vista=csv' . $filtro);
    httpEsperado($reporte, 200, 'GET del resumen CSV');
    $csv = $reporte['cuerpo'];
    echo "Salida CSV\n", $csv;
    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="UTF-8">' . $html['cuerpo']);
    $xpath = new DOMXPath($dom);
    $filas = [];
    foreach ($xpath->query('//tbody/tr') as $tr) {
        $celdas = [];
        foreach ($xpath->query('td', $tr) as $td) {
            $celdas[] = trim($td->textContent);
        }
        $filas[] = $celdas;
    }
    $csvFilas = array_map(static fn(string $linea): array => str_getcsv($linea, ',', '"', ''),
        explode("\n", trim($csv)));
    $total = array_pop($csvFilas);
    array_shift($csvFilas);
    comprobar($filas === $csvFilas, 'Mismos pedidos y cantidades en HTML y CSV', $filas);
    $totalesHtml = [];
    foreach ($xpath->query('//tfoot/tr/td') as $td) {
        $totalesHtml[] = (int) $td->textContent;
    }
    comprobar($total === ['Centro','', '', 'TOTAL','21','15','6'] && $totalesHtml === [21,15,6],
        'Mismos totales en HTML y CSV', $total);
    $vacio = $auditor->pedir('/?vista=csv&desde=2026-12-23');
    comprobar(str_contains($vacio['cuerpo'], 'Centro,,,TOTAL,0,0,0'), 'El filtro de fechas quita las filas fuera del rango');
}
