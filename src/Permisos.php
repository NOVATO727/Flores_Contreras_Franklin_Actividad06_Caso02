<?php
declare(strict_types=1);

namespace App;

final class Permisos
{
    public static function rol(array $actor, string $rol): void
    {
        if ($actor['rol'] !== $rol) {
            throw new ErrorCaso('Tu cuenta no puede realizar esta acción.', 403);
        }
    }

    public static function ver(array $actor, array $ola): void
    {
        if ((int) $actor['sede_id'] !== (int) $ola['sede_id']) {
            throw new ErrorCaso('El expediente pertenece a otra sede.', 403);
        }
    }

    public static function revisar(array $actor, array $ola): void
    {
        self::rol($actor, 'empacador');
        self::ver($actor, $ola);
        if ((int) $actor['id'] === (int) $ola['autor_id']) {
            throw new ErrorCaso('El autor no puede revisar su propio expediente.', 403);
        }
    }

    public static function corregir(array $actor, array $ola): void
    {
        self::rol($actor, 'recolector');
        self::ver($actor, $ola);
        if ((int) $actor['id'] !== (int) $ola['autor_id']) {
            throw new ErrorCaso('Solo el autor puede reenviar este expediente.', 403);
        }
    }
}
