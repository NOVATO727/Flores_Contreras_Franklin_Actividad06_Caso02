<?php
declare(strict_types=1);

namespace App;

final class ReporteHTML extends Reporte
{
    protected function renderizar(array $actor, ?string $desde, ?string $hasta, array $filas, array $totales): void
    {
        $csv = '?' . http_build_query(['vista' => 'csv', 'desde' => $desde, 'hasta' => $hasta]);
        vista('resumen', compact('actor', 'desde', 'hasta', 'filas', 'totales', 'csv'));
    }
}
