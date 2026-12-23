<?php
declare(strict_types=1);

namespace App;

final class ReglasReparto
{
    public static function repartir(array $pedidos, int $recogidas, int $stock): array
    {
        $demanda = array_sum(array_column($pedidos, 'demanda'));
        if ($recogidas < 1 || $recogidas > $stock || $recogidas > $demanda) {
            throw new ErrorCaso('La cantidad recogida debe ser positiva y no superar el stock ni la demanda.', 409);
        }

        usort($pedidos, static fn(array $a, array $b): int =>
            ((int) $a['prioridad'] <=> (int) $b['prioridad'])
            ?: strcmp($a['registrado_en'], $b['registrado_en'])
            ?: strcmp($a['codigo'], $b['codigo']));

        $disponibles = $recogidas;
        $reparto = [];
        foreach ($pedidos as $pedido) {
            $solicitadas = (int) $pedido['demanda'];
            $unidades = min($solicitadas, $disponibles);
            $disponibles -= $unidades;
            $reparto[] = [
                'pedido_id' => (int) $pedido['id'], 'demanda' => $solicitadas,
                'unidades' => $unidades, 'faltantes' => $solicitadas - $unidades,
            ];
        }
        return $reparto;
    }
}
