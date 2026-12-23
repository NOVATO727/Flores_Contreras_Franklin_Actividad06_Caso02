<?php
declare(strict_types=1);

namespace App;

final class Controlador
{
    public ?array $actor = null;

    public function __construct(private Repositorio $repo) {}

    public function atender(string $metodo, array $consulta, array $formulario): void
    {
        if (isset($_SESSION['cuenta'])) {
            $this->actor = $this->repo->fila(
                'SELECT c.id,c.nombre,c.rol,c.sede_id,s.nombre AS sede FROM cuentas c
                 JOIN sedes s ON s.id=c.sede_id WHERE c.id=?', [$_SESSION['cuenta']]
            );
        }
        match ($metodo) {
            'GET' => $this->consultar($consulta),
            'POST' => $this->procesar($formulario),
            default => throw new ErrorCaso('Método no permitido.', 405),
        };
    }

    private function consultar(array $consulta): void
    {
        if (!$this->actor) {
            vista('ingreso');
            return;
        }
        $actor = $this->actor;
        $olas = new ConsultaOla($this->repo);
        $pantalla = $consulta['vista'] ?? ($actor['rol'] === 'auditoria' ? 'resumen' : 'olas');
        switch ($pantalla) {
            case 'olas':
                vista('olas', ['actor' => $actor, 'olas' => $olas->lista($actor)]);
                break;
            case 'detalle':
                $datos = $olas->detalle($actor, entero($consulta['id'] ?? null, 'reparto'));
                $datos['actor'] = $actor;
                $datos['clave'] = bin2hex(random_bytes(16));
                if ($actor['rol'] === 'recolector' && (int) $actor['id'] === (int) $datos['ola']['autor_id']
                    && $datos['ola']['estado'] === 'Devuelta') {
                    $datos['pedidos'] = $olas->disponibles($actor, $datos['ola']['referencia']);
                }
                vista('detalle', $datos);
                break;
            case 'nueva':
                Permisos::rol($actor, 'recolector');
                vista('nueva', ['actor' => $actor, 'productos' => $olas->productos($actor),
                    'pedidos' => $olas->disponibles($actor)]);
                break;
            case 'resumen':
                (new ReporteHTML($this->repo))->mostrar($actor, $consulta);
                break;
            case 'csv':
                (new ReporteCSV($this->repo))->mostrar($actor, $consulta);
                break;
            default:
                throw new ErrorCaso('Página no encontrada.', 404);
        }
    }

    private function procesar(array $datos): void
    {
        $token = $datos['token'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['token'], $token)) {
            throw new ErrorCaso('Recarga la página antes de enviar el formulario.', 403);
        }
        $accion = $datos['accion'] ?? '';
        if ($accion === 'entrar') {
            $this->entrar($datos);
            return;
        }
        $actor = $this->actor ?? throw new ErrorCaso('Inicia sesión para continuar.', 401);
        if ($accion === 'salir') {
            $_SESSION = [];
            session_regenerate_id(true);
            $this->volver('./');
            return;
        }
        $preparacion = new PreparacionOla($this->repo);
        if ($accion === 'enviar') {
            $id = $preparacion->enviar($actor, texto($datos['referencia'] ?? null, 20, 'referencia'),
                fecha($datos['fecha'] ?? null), texto($datos['documento'] ?? null, 100, 'documento'),
                entero($datos['recogidas'] ?? null, 'unidades recogidas'), $this->pedidos($datos));
        } else {
            $id = entero($datos['id'] ?? null, 'reparto');
            $version = entero($datos['version'] ?? null, 'versión');
            match ($accion) {
                'reenviar' => $preparacion->reenviar($actor, $id, $version,
                    texto($datos['documento'] ?? null, 100, 'documento'),
                    entero($datos['recogidas'] ?? null, 'unidades recogidas'), $this->pedidos($datos)),
                'devolver' => $preparacion->devolver($actor, $id, $version, texto($datos['motivo'] ?? null, 200, 'motivo')),
                'confirmar' => (new ConfirmacionOla($this->repo))->confirmar($actor, $id, $version,
                    entero($datos['recogidas'] ?? null, 'unidades recogidas'), texto($datos['clave'] ?? null, 32, 'clave')),
                default => throw new ErrorCaso('Acción no encontrada.', 404),
            };
        }
        $this->volver('?vista=detalle&id=' . $id);
    }

    private function entrar(array $datos): void
    {
        $usuario = texto($datos['usuario'] ?? null, 40, 'usuario');
        $clave = $datos['clave'] ?? '';
        $cuenta = $this->repo->fila('SELECT id,clave_hash FROM cuentas WHERE usuario=?', [$usuario]);
        if (!$cuenta || !is_string($clave) || !password_verify($clave, $cuenta['clave_hash'])) {
            throw new ErrorCaso('El usuario o la contraseña son incorrectos.', 401);
        }
        session_regenerate_id(true);
        $_SESSION = ['cuenta' => $cuenta['id'], 'token' => bin2hex(random_bytes(32))];
        $this->volver('./');
    }

    private function pedidos(array $datos): array
    {
        $ids = $datos['pedidos'] ?? [];
        if (!is_array($ids) || count($ids) > 100) {
            throw new ErrorCaso('Selecciona hasta 100 pedidos.', 422);
        }
        return array_map(static fn(mixed $id): int => entero($id, 'pedido'), array_values($ids));
    }

    private function volver(string $ruta): void
    {
        header('Location: ' . $ruta, true, 303);
    }
}
