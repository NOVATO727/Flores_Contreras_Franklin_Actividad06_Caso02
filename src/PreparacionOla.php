<?php
declare(strict_types=1);

namespace App;

final class PreparacionOla
{
    public function __construct(private Repositorio $repo) {}

    public function enviar(array $actor, string $referencia, string $fecha, string $documento, int $unidades, array $ids): int
    {
        Permisos::rol($actor, 'recolector');
        return $this->repo->transaccion(function () use ($actor, $referencia, $fecha, $documento, $unidades, $ids): int {
            $this->validarPedidos((int) $actor['sede_id'], $referencia, $ids, $unidades);
            $id = $this->repo->ejecutar(
                'INSERT INTO olas (sede_id,referencia,autor_id,fecha) VALUES (?,?,?,?)',
                [$actor['sede_id'], $referencia, $actor['id'], $fecha]
            );
            $this->guardarVersion($id, 1, $actor, $documento, $unidades, $ids, 'Enviar');
            return $id;
        });
    }

    public function devolver(array $actor, int $id, int $version, string $motivo): void
    {
        $this->repo->transaccion(function () use ($actor, $id, $version, $motivo): void {
            $ola = $this->bloquear($id);
            Permisos::revisar($actor, $ola);
            $this->comprobarEstado($ola, $version, 'En revisión');
            $this->repo->ejecutar("UPDATE olas SET estado='Devuelta' WHERE id=?", [$id]);
            $this->repo->ejecutar(
                "INSERT INTO movimientos (ola_id,version_documento,actor_id,accion,motivo) VALUES (?,?,?,'Devolver',?)",
                [$id, $version, $actor['id'], $motivo]
            );
        });
    }

    public function reenviar(array $actor, int $id, int $version, string $documento, int $unidades, array $ids): void
    {
        $this->repo->transaccion(function () use ($actor, $id, $version, $documento, $unidades, $ids): void {
            $ola = $this->bloquear($id);
            Permisos::corregir($actor, $ola);
            $this->comprobarEstado($ola, $version, 'Devuelta');
            $this->validarPedidos((int) $ola['sede_id'], $ola['referencia'], $ids, $unidades);
            $nueva = $version + 1;
            $this->guardarVersion($id, $nueva, $actor, $documento, $unidades, $ids, 'Reenviar');
            $this->repo->ejecutar("UPDATE olas SET version=?,estado='En revisión' WHERE id=?", [$nueva, $id]);
        });
    }

    private function validarPedidos(int $sede, string $referencia, array $ids, int $unidades): void
    {
        if ($ids === [] || count($ids) !== count(array_unique($ids))) {
            throw new ErrorCaso('Selecciona uno o más pedidos distintos.', 422);
        }
        $stock = $this->repo->fila('SELECT unidades FROM stock WHERE sede_id=? AND referencia=? FOR UPDATE', [$sede, $referencia]);
        $demanda = 0;
        foreach ($ids as $id) {
            $pedido = $this->repo->fila(
                'SELECT CAST(p.solicitadas AS SIGNED) - COALESCE(
                    (SELECT SUM(r.unidades) FROM repartos r WHERE r.pedido_id=p.id),0) AS demanda
                 FROM pedidos p WHERE p.id=? AND p.sede_id=? AND p.referencia=?',
                [$id, $sede, $referencia]
            );
            if (!$pedido || (int) $pedido['demanda'] < 1) {
                throw new ErrorCaso('Selecciona pedidos pendientes de la misma sede y referencia.', 409);
            }
            $demanda += (int) $pedido['demanda'];
        }
        if (!$stock || $unidades < 1 || $unidades > (int) $stock['unidades'] || $unidades > $demanda) {
            throw new ErrorCaso('La cantidad recogida supera el stock o la demanda.', 409);
        }
    }

    private function guardarVersion(int $id, int $version, array $actor, string $documento, int $unidades, array $ids, string $accion): void
    {
        $this->repo->ejecutar(
            'INSERT INTO ola_versiones (ola_id,version,documento,recogidas,autor_id) VALUES (?,?,?,?,?)',
            [$id, $version, $documento, $unidades, $actor['id']]
        );
        foreach ($ids as $pedido) {
            $this->repo->ejecutar('INSERT INTO ola_pedidos VALUES (?,?,?)', [$id, $version, $pedido]);
        }
        $this->repo->ejecutar(
            'INSERT INTO movimientos (ola_id,version_documento,actor_id,accion) VALUES (?,?,?,?)',
            [$id, $version, $actor['id'], $accion]
        );
    }

    private function bloquear(int $id): array
    {
        return $this->repo->buscarOla($id, true) ?? throw new ErrorCaso('Expediente no encontrado.', 404);
    }

    private function comprobarEstado(array $ola, int $version, string $estado): void
    {
        if ((int) $ola['version'] !== $version || $ola['estado'] !== $estado) {
            throw new ErrorCaso('El expediente cambió. Abre su versión actual.', 409);
        }
    }
}
