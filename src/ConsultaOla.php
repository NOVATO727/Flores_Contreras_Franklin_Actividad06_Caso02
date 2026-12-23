<?php
declare(strict_types=1);

namespace App;

final class ConsultaOla
{
    public function __construct(private Repositorio $repo) {}

    public function lista(array $actor): array
    {
        return $this->repo->filas(
            'SELECT o.*, s.nombre AS producto, c.nombre AS autor, v.documento, v.recogidas
             FROM olas o
             JOIN stock s ON s.sede_id=o.sede_id AND s.referencia=o.referencia
             JOIN cuentas c ON c.id=o.autor_id
             JOIN ola_versiones v ON v.ola_id=o.id AND v.version=(
                 SELECT MAX(version) FROM ola_versiones WHERE ola_id=o.id
             )
             WHERE o.sede_id=?
             ORDER BY o.fecha DESC,o.id DESC',
            [$actor['sede_id']]
        );
    }

    public function detalle(array $actor, int $id): array
    {
        $ola = $this->repo->buscarOla($id) ?? throw new ErrorCaso('Expediente no encontrado.', 404);
        Permisos::ver($actor, $ola);
        $versiones = $this->repo->filas(
            'SELECT v.*,c.nombre AS autor FROM ola_versiones v JOIN cuentas c ON c.id=v.autor_id
             WHERE v.ola_id=? ORDER BY v.version DESC', [$id]
        );
        foreach ($versiones as &$version) {
            $version['pedidos'] = $this->repo->pedidosDe($id, (int) $version['version']);
        }
        unset($version);
        $producto = $this->repo->fila('SELECT nombre,unidades FROM stock WHERE sede_id=? AND referencia=?',
            [$ola['sede_id'], $ola['referencia']]);
        $historial = $this->repo->filas(
            'SELECT m.*,c.nombre AS actor FROM movimientos m JOIN cuentas c ON c.id=m.actor_id
             WHERE m.ola_id=? ORDER BY m.id DESC', [$id]
        );
        $recibo = $this->repo->fila(
            'SELECT r.ola_id,r.unidades,r.stock_final,r.fecha,c.nombre AS actor
             FROM confirmaciones r JOIN cuentas c ON c.id=r.actor_id WHERE r.ola_id=?', [$id]
        );
        $reparto = $this->repo->filas(
            'SELECT p.codigo,r.demanda,r.unidades,r.faltantes FROM repartos r JOIN pedidos p ON p.id=r.pedido_id
             WHERE r.ola_id=? ORDER BY p.prioridad,p.registrado_en,p.codigo', [$id]
        );
        return compact('ola', 'versiones', 'producto', 'historial', 'recibo', 'reparto');
    }

    public function disponibles(array $actor, ?string $referencia = null): array
    {
        return $this->repo->filas(
            'SELECT p.*,CAST(p.solicitadas AS SIGNED)-COALESCE(
                (SELECT SUM(r.unidades) FROM repartos r WHERE r.pedido_id=p.id),0
             ) AS demanda FROM pedidos p
             WHERE p.sede_id=? AND (? IS NULL OR p.referencia=?)
             HAVING demanda>0 ORDER BY p.referencia,p.prioridad,p.registrado_en,p.codigo',
            [$actor['sede_id'], $referencia, $referencia]
        );
    }

    public function productos(array $actor): array
    {
        return $this->repo->filas('SELECT * FROM stock WHERE sede_id=? ORDER BY nombre', [$actor['sede_id']]);
    }
}
