<?php
declare(strict_types=1);

namespace App;

interface Repositorio
{
    public function filas(string $sql, array $parametros = []): array;
    public function fila(string $sql, array $parametros = []): ?array;
    public function ejecutar(string $sql, array $parametros = []): int;
    public function buscarOla(int $id, bool $bloquear = false): ?array;
    public function buscarClave(int $actor, string $clave): ?array;
    public function pedidosDe(int $id, int $version): array;
    public function transaccion(callable $operacion): mixed;
}
