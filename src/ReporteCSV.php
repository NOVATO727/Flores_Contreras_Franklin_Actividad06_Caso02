<?php
declare(strict_types=1);

namespace App;

final class ReporteCSV extends Reporte
{
    protected function renderizar(array $actor, ?string $desde, ?string $hasta, array $filas, array $totales): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="resumen-reparto.csv"');
        $salida = fopen('php://output', 'wb');
        fputcsv($salida, ['Sede', 'Fecha', 'Ola', 'Pedido', 'Demanda', 'Entregadas', 'Pendientes'], ',', '"', '');
        foreach ($filas as $fila) {
            fputcsv($salida, array_values($fila), ',', '"', '');
        }
        fputcsv($salida, [$actor['sede'], '', '', 'TOTAL', ...array_values($totales)], ',', '"', '');
        fclose($salida);
    }
}
