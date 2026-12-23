<?php
declare(strict_types=1);

namespace App;

abstract class Reporte
{
    public function __construct(private Repositorio $repo) {}

    final public function mostrar(array $actor, array $consulta): void
    {
        Permisos::rol($actor, 'auditoria');
        $sede = entero($consulta['sede'] ?? $actor['sede_id'], 'sede');
        if ($sede !== (int) $actor['sede_id']) {
            throw new ErrorCaso('Solo puedes consultar el resumen de tu sede.', 403);
        }
        $desde = ($consulta['desde'] ?? '') === '' ? null : fecha($consulta['desde']);
        $hasta = ($consulta['hasta'] ?? '') === '' ? null : fecha($consulta['hasta']);
        if ($desde !== null && $hasta !== null && $desde > $hasta) {
            throw new ErrorCaso('La fecha inicial debe ser anterior o igual a la final.', 422);
        }
        $filas = $this->repo->filas('CALL resumen_reparto(?,?,?,?)', [$actor['id'], $sede, $desde, $hasta]);
        $totales = [];
        foreach (['demanda', 'unidades', 'faltantes'] as $campo) {
            $totales[$campo] = array_sum(array_column($filas, $campo));
        }
        $this->renderizar($actor, $desde, $hasta, $filas, $totales);
    }

    abstract protected function renderizar(array $actor, ?string $desde, ?string $hasta, array $filas, array $totales): void;
}
