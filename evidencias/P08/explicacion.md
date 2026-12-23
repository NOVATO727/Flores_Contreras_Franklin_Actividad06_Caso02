# Dos empacadores confirman al mismo tiempo

Usé `empacador_centro` y `empacador_centro2` en dos sesiones y dos servidores PHP, con claves distintas para la versión 1.

**Esperado.** Esperaba una respuesta 303 para abrir el comprobante y una 409. El resumen debía quedar como P01.

**Resultado.** Se dio una respuesta de cada tipo y se guardó una sola confirmación. La pantalla y el CSV mostraron los mismos pedidos y totales que P01.

[Salida de la ejecución](salida.txt) · [Consulta de comprobación](consulta.sql) · [Commit probado](../../evidencias.md#versión-probada)
