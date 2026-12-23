<?php
declare(strict_types=1);

return [
    'puerto' => (int) (getenv('REPARTO_PUERTO') ?: 3306),
    'base' => getenv('REPARTO_BASE') ?: 'frank_reparto_caso02',
    'usuario' => getenv('REPARTO_USUARIO') ?: 'reparto02_app',
    'clave' => getenv('REPARTO_CLAVE') !== false ? getenv('REPARTO_CLAVE') : 'Reparto02-solo-local!',
];
