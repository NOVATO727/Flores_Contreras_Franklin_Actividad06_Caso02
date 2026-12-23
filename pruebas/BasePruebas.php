<?php
declare(strict_types=1);

final class BasePruebas
{
    public const NOMBRE = 'frank_reparto_caso02_pruebas';
    public readonly PDO $pdo;

    public function __construct()
    {
        $config = configuracion();
        $config['base'] = self::NOMBRE;
        $config['usuario'] = getenv('REPARTO_PRUEBAS_USUARIO') ?: 'root';
        $config['clave'] = getenv('REPARTO_PRUEBAS_CLAVE') ?: '';
        $this->pdo = conectar($config);
        if ($this->pdo->query('SELECT DATABASE()')->fetchColumn() !== self::NOMBRE) {
            throw new RuntimeException('Las pruebas solo pueden usar su propia base.');
        }
    }

    public function reiniciar(int $recogidas = 15): void
    {
        $this->pdo->beginTransaction();
        try {
            foreach (['movimientos','pendientes','repartos','confirmaciones','ola_pedidos',
                'ola_versiones','olas','pedidos','stock','cuentas','sedes'] as $tabla) {
                $this->pdo->exec('DELETE FROM ' . $tabla);
            }
            $semilla = file_get_contents(__DIR__ . '/../sql/02-datos.sql');
            $this->pdo->exec($semilla);
            $this->pdo->prepare('UPDATE ola_versiones SET recogidas=? WHERE ola_id=1 AND version=1')->execute([$recogidas]);
            $this->pdo->commit();
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
        echo "Datos iniciales Centro | ola 1 | versión 1 | stock 25 | recogidas $recogidas\n";
    }

    public function estado(): array
    {
        $sql = [
            'olas' => 'SELECT id,estado,version FROM olas ORDER BY id',
            'stock' => 'SELECT sede_id,unidades FROM stock ORDER BY sede_id',
            'confirmaciones' => 'SELECT ola_id,actor_id,clave,unidades,stock_final FROM confirmaciones ORDER BY ola_id',
            'repartos' => 'SELECT r.ola_id,p.codigo,r.demanda,r.unidades,r.faltantes FROM repartos r
                           JOIN pedidos p ON p.id=r.pedido_id ORDER BY r.ola_id,p.codigo',
            'pendientes' => 'SELECT p.codigo,q.ola_id,q.unidades FROM pendientes q JOIN pedidos p ON p.id=q.pedido_id ORDER BY p.codigo',
            'movimientos' => 'SELECT ola_id,version_documento,actor_id,accion,motivo FROM movimientos ORDER BY id',
        ];
        return array_map(fn(string $consulta): array => $this->pdo->query($consulta)->fetchAll(), $sql);
    }
}
