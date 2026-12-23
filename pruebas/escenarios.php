<?php
declare(strict_types=1);

function escenarios(BasePruebas $base): array
{
    $centro = static fn(): ClienteWeb => new ClienteWeb(8233, 'empacador_centro');
    return [
        'P01' => static function () use ($base, $centro): void {
            $base->reiniciar();
            confirmarYVer($centro(), 15);
            verificarReparto($base, ['A'=>2,'B'=>6,'C'=>7], ['A'=>6], 10);
            verificarResumen(new ClienteWeb(8233, 'auditoria_centro'));
        },
        'P02' => static function () use ($base, $centro): void {
            $base->reiniciar(21);
            confirmarYVer($centro(), 21);
            verificarReparto($base, ['A'=>8,'B'=>6,'C'=>7], [], 4);
        },
        'P03' => static function () use ($base, $centro): void {
            $base->reiniciar(22);
            $antes = $base->estado();
            $web = $centro();
            httpEsperado($web->post(formulario(22)), 409, 'Se rechazan 22 unidades para una demanda de 21');
            $despues = $base->estado();
            comprobar($antes === $despues, 'Stock, versión, comprobante y movimientos sin cambios', $despues);
        },
        'P04' => static function () use ($base, $centro): void {
            $base->reiniciar(5);
            confirmarYVer($centro(), 5);
            verificarReparto($base, ['A'=>0,'B'=>5,'C'=>0], ['A'=>8,'B'=>1,'C'=>7], 20);
        },
        'P05' => static function () use ($base, $centro): void {
            $base->reiniciar();
            $antes = $base->estado();
            $sur = new ClienteWeb(8233, 'empacador_sur');
            httpEsperado($sur->pedir('/?vista=detalle&id=1'), 403, 'Empacador de Sur intenta ver Centro');
            httpEsperado($sur->post(formulario()), 403, 'Empacador de Sur intenta confirmar Centro');
            comprobar($antes === $base->estado(), 'Las solicitudes de otra sede no modifican la base');
            confirmarYVer($centro(), 15);
            httpEsperado($sur->post(formulario(4, '2', 1, 2)), 303, 'Sur confirma su propia ola');
            $auditor = new ClienteWeb(8233, 'auditoria_sur');
            httpEsperado($auditor->pedir('/?vista=csv&sede=1'), 403, 'Auditoría de Sur intenta exportar Centro');
            $csv = $auditor->pedir('/?vista=csv&desde=2026-12-22&hasta=2026-12-22');
            httpEsperado($csv, 200, 'Auditoría exporta su sede');
            echo "Salida CSV\n", $csv['cuerpo'];
            comprobar(str_contains($csv['cuerpo'], 'Sur,2026-12-22,2,S-01,4,4,0')
                && !str_contains($csv['cuerpo'], 'Centro'), 'Solo se exportan pedidos de Sur');
        },
        'P06' => static function () use ($base, $centro): void {
            $base->reiniciar();
            $web = $centro();
            $antes = $base->estado();
            $base->pdo->exec("CREATE TRIGGER prueba_fallo_movimiento BEFORE INSERT ON movimientos
                FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Fallo de prueba en el historial'");
            try {
                httpEsperado($web->post(formulario()), 500, 'Se provoca un fallo al guardar el historial');
                $despues = $base->estado();
                comprobar($antes === $despues, 'Se deshacen stock, versión, comprobante, clave y reparto', $despues);
            } finally {
                $base->pdo->exec('DROP TRIGGER prueba_fallo_movimiento');
            }
            confirmarYVer($web, 15);
            verificarReparto($base, ['A'=>2,'B'=>6,'C'=>7], ['A'=>6], 10);
        },
        'P07' => static function () use ($base, $centro): void {
            $base->reiniciar();
            $web = $centro();
            $original = confirmarYVer($web, 15);
            $antes = $base->estado();
            $repetida = $web->post(formulario());
            httpEsperado($repetida, 303, 'Se repite la confirmación con la misma clave y datos');
            comprobar($repetida['location'] === $original['location'], 'Mismo comprobante', $repetida['location']);
            httpEsperado($web->post(formulario(14)), 409, 'Cambiar datos con la misma clave da conflicto');
            httpEsperado($web->post(formulario(15, '2')), 409, 'Una clave nueva no vuelve a confirmar la versión anterior');
            comprobar($antes === $base->estado(), 'No cambian stock, comprobante, reparto ni historial');
        },
        'P08' => static function () use ($base, $centro): void {
            $base->reiniciar();
            $web = $centro();
            $otra = new ClienteWeb(8234, 'empacador_centro2');
            $uno = $web->solicitud('/', formulario());
            $dos = $otra->solicitud('/', formulario(15, '2'));
            $base->pdo->exec('CREATE TRIGGER prueba_pausa_confirmar BEFORE INSERT ON confirmaciones FOR EACH ROW DO SLEEP(0.5)');
            $multi = curl_multi_init();
            try {
                curl_multi_add_handle($multi, $uno);
                curl_multi_add_handle($multi, $dos);
                do {
                    curl_multi_exec($multi, $activas);
                    if ($activas) {
                        curl_multi_select($multi, 0.2);
                    }
                } while ($activas);
                $r1 = $web->leer($uno, curl_multi_getcontent($uno));
                $r2 = $otra->leer($dos, curl_multi_getcontent($dos));
            } finally {
                curl_multi_remove_handle($multi, $uno);
                curl_multi_remove_handle($multi, $dos);
                curl_multi_close($multi);
                curl_close($uno);
                curl_close($dos);
                $base->pdo->exec('DROP TRIGGER prueba_pausa_confirmar');
            }
            $codigos = [$r1['codigo'],$r2['codigo']];
            echo 'Centro / Centro2 | HTTP ', implode(' / ', $codigos), PHP_EOL;
            sort($codigos);
            comprobar($codigos === [303,409], 'Un comprobante y un conflicto concurrente', $codigos);
            verificarReparto($base, ['A'=>2,'B'=>6,'C'=>7], ['A'=>6], 10);
            verificarResumen(new ClienteWeb(8233, 'auditoria_centro'));
        },
        'Variacion' => static function () use ($base, $centro): void {
            $base->reiniciar();
            $base->pdo->exec('UPDATE pedidos SET prioridad=1 WHERE sede_id=1');
            comprobar(true, 'Se igualan las prioridades de A, B y C');
            confirmarYVer($centro(), 15);
            verificarReparto($base, ['A'=>8,'B'=>6,'C'=>1], ['C'=>6], 10);
        },
        'RF04' => static function () use ($base, $centro): void {
            $base->reiniciar();
            $autor = new ClienteWeb(8233, 'recolector_centro');
            $web = $centro();
            httpEsperado($autor->post(formulario()), 403, 'El recolector no puede confirmar');
            $base->pdo->exec("UPDATE cuentas SET rol='empacador' WHERE id=1");
            try {
                httpEsperado($autor->post(formulario()), 403, 'Un empacador tampoco confirma una ola de la que es autor');
            } finally {
                $base->pdo->exec("UPDATE cuentas SET rol='recolector' WHERE id=1");
            }
            httpEsperado($web->post(['accion'=>'devolver','id'=>1,'version'=>1,'motivo'=>'Revisar conteo']), 303, 'Empacador devuelve con motivo');
            $antes = $base->estado();
            comprobar($antes['olas'][0]['estado'] === 'Devuelta' && $antes['movimientos'][0]['motivo'] === 'Revisar conteo',
                'Se registra devolución y motivo', $antes['movimientos']);
            httpEsperado($autor->post(['accion'=>'reenviar','id'=>1,'version'=>1,'documento'=>'Guía Centro corregida',
                'recogidas'=>14,'pedidos'=>[1,2,3]]), 303, 'Recolector reenvía la versión corregida');
            $versiones = $base->pdo->query('SELECT version,documento,recogidas FROM ola_versiones WHERE ola_id=1 ORDER BY version')->fetchAll();
            comprobar(array_column($versiones,'version') === [1,2] && array_column($versiones,'recogidas') === [15,14],
                'Se conserva el documento original y la versión corregida', $versiones);
            httpEsperado($web->post(formulario()), 409, 'El formulario anterior queda vencido');
            httpEsperado($web->post(formulario(14,'2',2)), 303, 'El empacador confirma la versión nueva');
        },
        'Pendiente' => static function () use ($base, $centro): void {
            $base->reiniciar();
            $web = $centro();
            confirmarYVer($web, 15);
            $autor = new ClienteWeb(8233, 'recolector_centro');
            $alta = $autor->post(['accion'=>'enviar','referencia'=>'CUAD-A4','fecha'=>'2026-12-22',
                'documento'=>'Completar pedido A','recogidas'=>6,'pedidos'=>[1]]);
            httpEsperado($alta, 303, 'Se crea una ola con las seis unidades faltantes');
            parse_str(parse_url($alta['location'], PHP_URL_QUERY), $parametros);
            httpEsperado($web->post(formulario(6,'2',1,(int) $parametros['id'])), 303, 'Se confirma la segunda ola');
            $estado = $base->estado();
            comprobar($estado['pendientes'] === [], 'Se elimina el pendiente completado');
            comprobar($estado['stock'][0]['unidades'] === 4, 'Stock Centro después de dos olas', $estado['stock'][0]['unidades']);
            $csv = (new ClienteWeb(8233, 'auditoria_centro'))->pedir('/?vista=csv');
            echo "Salida CSV\n", $csv['cuerpo'];
            comprobar(str_contains($csv['cuerpo'], 'Centro,,,TOTAL,21,21,0'), 'El reporte no repite la demanda de A');
        },
    ];
}
