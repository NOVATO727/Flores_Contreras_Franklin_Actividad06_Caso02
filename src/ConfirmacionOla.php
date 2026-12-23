<?php
declare(strict_types=1);

namespace App;

final class ConfirmacionOla
{
    public function __construct(private Repositorio $repo) {}

    public function confirmar(array $actor, int $id, int $version, int $recogidas, string $clave): int
    {
        if (!preg_match('/\A[a-f0-9]{32}\z/', $clave)) {
            throw new ErrorCaso('La clave de confirmación no es válida.', 422);
        }
        $ola = $this->repo->buscarOla($id) ?? throw new ErrorCaso('Expediente no encontrado.', 404);
        Permisos::revisar($actor, $ola);
        $huella = hash('sha256', json_encode([$id, $version, $recogidas], JSON_THROW_ON_ERROR));

        return $this->repo->transaccion(function () use ($actor, $id, $version, $recogidas, $clave, $huella): int {
            $ola = $this->repo->buscarOla($id, true) ?? throw new ErrorCaso('Expediente no encontrado.', 404);
            Permisos::revisar($actor, $ola);
            // Un reintento válido llega con la versión anterior. La clave se comprueba primero.
            $confirmacion = $this->repo->buscarClave((int) $actor['id'], $clave);
            if ($confirmacion) {
                if ((int) $confirmacion['ola_id'] !== $id || !hash_equals($confirmacion['huella'], $huella)) {
                    throw new ErrorCaso('La clave ya se usó con otros datos.', 409);
                }
                return $id;
            }
            if ((int) $ola['version'] !== $version || $ola['estado'] !== 'En revisión') {
                throw new ErrorCaso('El expediente cambió. Abre su versión actual.', 409);
            }
            $stock = $this->repo->fila(
                'SELECT unidades FROM stock WHERE sede_id=? AND referencia=? FOR UPDATE',
                [$ola['sede_id'], $ola['referencia']]
            );
            $documento = $this->repo->fila(
                'SELECT recogidas FROM ola_versiones WHERE ola_id=? AND version=?', [$id, $version]
            );
            if (!$stock || !$documento || (int) $documento['recogidas'] !== $recogidas) {
                throw new ErrorCaso('Las unidades no coinciden con el documento enviado.', 409);
            }
            $pedidos = $this->repo->pedidosDe($id, $version);
            foreach ($pedidos as $pedido) {
                if ((int) $pedido['sede_id'] !== (int) $ola['sede_id'] || $pedido['referencia'] !== $ola['referencia']) {
                    throw new ErrorCaso('Hay un pedido ajeno a la sede o referencia de la ola.', 409);
                }
            }
            $resultado = ReglasReparto::repartir($pedidos, $recogidas, (int) $stock['unidades']);
            $entregadas = array_sum(array_column($resultado, 'unidades'));
            $saldo = (int) $stock['unidades'] - $entregadas;
            $this->guardar($ola, $actor, $version, $clave, $huella, $resultado, $entregadas, $saldo);
            return $id;
        });
    }

    private function guardar(array $ola, array $actor, int $version, string $clave, string $huella, array $resultado, int $entregadas, int $saldo): void
    {
        $id = (int) $ola['id'];
        $this->repo->ejecutar('UPDATE stock SET unidades=? WHERE sede_id=? AND referencia=?', [$saldo, $ola['sede_id'], $ola['referencia']]);
        $this->repo->ejecutar(
            'INSERT INTO confirmaciones (ola_id,version_documento,actor_id,clave,huella,unidades,stock_final) VALUES (?,?,?,?,?,?,?)',
            [$id, $version, $actor['id'], $clave, $huella, $entregadas, $saldo]
        );
        foreach ($resultado as $fila) {
            $pedido = $fila['pedido_id'];
            $faltan = $fila['faltantes'];
            $this->repo->ejecutar(
                'INSERT INTO repartos VALUES (?,?,?,?,?)', [$id, $pedido, $fila['demanda'], $fila['unidades'], $faltan]
            );
            if ($faltan > 0) {
                $this->repo->ejecutar(
                    'INSERT INTO pendientes VALUES (?,?,?) AS nuevo
                     ON DUPLICATE KEY UPDATE ola_id=nuevo.ola_id, unidades=nuevo.unidades',
                    [$pedido, $id, $faltan]
                );
            } else {
                $this->repo->ejecutar('DELETE FROM pendientes WHERE pedido_id=?', [$pedido]);
            }
        }
        $this->repo->ejecutar("UPDATE olas SET estado='Confirmada',version=version+1 WHERE id=?", [$id]);
        $this->repo->ejecutar(
            "INSERT INTO movimientos (ola_id,version_documento,actor_id,accion) VALUES (?,?,?,'Confirmar')",
            [$id, $version, $actor['id']]
        );
    }
}
