<?php
declare(strict_types=1);

namespace App;

use PDO;
use PDOStatement;
use Throwable;

final class RepositorioPDO implements Repositorio
{
    public function __construct(private PDO $pdo) {}

    private function consulta(string $sql, array $parametros): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($parametros);
        return $stmt;
    }

    public function filas(string $sql, array $parametros = []): array
    {
        $stmt = $this->consulta($sql, $parametros);
        $filas = $stmt->fetchAll();
        $stmt->closeCursor();
        return $filas;
    }

    public function fila(string $sql, array $parametros = []): ?array
    {
        $stmt = $this->consulta($sql, $parametros);
        $fila = $stmt->fetch();
        $stmt->closeCursor();
        return $fila ?: null;
    }

    public function ejecutar(string $sql, array $parametros = []): int
    {
        $this->consulta($sql, $parametros)->closeCursor();
        return (int) $this->pdo->lastInsertId();
    }

    public function buscarOla(int $id, bool $bloquear = false): ?array
    {
        $sql = 'SELECT * FROM olas WHERE id=?' . ($bloquear ? ' FOR UPDATE' : '');
        return $this->fila($sql, [$id]);
    }

    public function buscarClave(int $actor, string $clave): ?array
    {
        return $this->fila(
            'SELECT * FROM confirmaciones WHERE actor_id=? AND clave=? FOR UPDATE',
            [$actor, $clave]
        );
    }

    public function pedidosDe(int $id, int $version): array
    {
        return $this->filas(
            'SELECT p.*, CAST(p.solicitadas AS SIGNED) - COALESCE(
                (SELECT SUM(r.unidades) FROM repartos r WHERE r.pedido_id=p.id), 0
             ) AS demanda
             FROM ola_pedidos op JOIN pedidos p ON p.id=op.pedido_id
             WHERE op.ola_id=? AND op.version=?
             ORDER BY p.prioridad, p.registrado_en, p.codigo',
            [$id, $version]
        );
    }

    public function transaccion(callable $operacion): mixed
    {
        $this->pdo->exec('SET TRANSACTION ISOLATION LEVEL READ COMMITTED');
        $this->pdo->beginTransaction();
        try {
            $resultado = $operacion();
            $this->pdo->commit();
            return $resultado;
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
    }
}
