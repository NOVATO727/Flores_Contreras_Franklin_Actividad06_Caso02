# Evidencias del Caso 02

Cada carpeta reúne los datos iniciales, los pasos, lo que se esperaba, la salida real y la consulta para verificarlo en MySQL. Las consultas se usan justo después de correr su prueba. La siguiente prueba vuelve a cargar los datos de inicio.

| Caso | Qué se comprobó | Resultado |
| --- | --- | --- |
| [P01](evidencias/P01/explicacion.md) | Repartir 15 unidades | B recibió 6, C recibió 7 y A recibió 2. Quedaron 10 en stock y 6 pendientes de A. |
| [P02](evidencias/P02/explicacion.md) | Repartir 21 unidades | Se cubrieron los tres pedidos. Quedaron 4 en stock. |
| [P03](evidencias/P03/explicacion.md) | Intentar repartir 22 unidades | Error 409. El stock y el expediente quedaron igual. |
| [P04](evidencias/P04/explicacion.md) | Repartir 5 unidades | B recibió las 5. Quedaron pendientes B1, C7 y A8. |
| [P05](evidencias/P05/explicacion.md) | Separar Centro y Sur | Los intentos desde Sur sobre Centro dieron 403. El CSV de Sur solo mostró su pedido. |
| [P06](evidencias/P06/explicacion.md) | Forzar un fallo y reintentar | El fallo no dejó cambios. La misma clave funcionó al volver a enviar. |
| [P07](evidencias/P07/explicacion.md) | Repetir el mismo envío | Se recuperó el comprobante #1. Cambiar las unidades con la misma clave dio 409. |
| [P08](evidencias/P08/explicacion.md) | Confirmar desde dos sesiones | Una confirmación avanzó a v2 y la otra recibió 409. |
| [Variación](evidencias/Variacion/explicacion.md) | Igualar las prioridades | A recibió 8, B recibió 6 y C recibió 1. Quedaron 6 pendientes de C. |
| [RF04](evidencias/RF04/explicacion.md) | Devolver y corregir | Se guardaron el motivo y las dos versiones del documento. |
| [Pendiente](evidencias/Pendiente/explicacion.md) | Completar el pedido en otra ola | El pedido A se completó y el resumen contó su demanda una sola vez. |

## Prueba en el navegador

En Chrome, ingresé como `empacador_centro`, abrí la ola 1 con **Revisar** y confirmé el reparto. Luego ingresé como `auditoria_centro`, apliqué el filtro del 22/12/2026 y descargué el CSV. MySQLi devolvió los mismos totales con la cuenta de lectura.

[Comprobante en Chrome](evidencias/P01/navegador.png) · [Resumen en Chrome](evidencias/P01/auditoria.png) · [CSV descargado](evidencias/P01/resumen.csv) · [Salida MySQLi](evidencias/P01/mysqli.txt)

## Dónde se espera el turno

Al confirmar, `ConfirmacionOla.php` pide a `RepositorioPDO.php` que bloquee la fila de la ola con `SELECT ... FOR UPDATE`. Así la segunda confirmación espera a que termine la primera. Antes de repartir, se bloquea también la fila de stock de esa sede y referencia. Si falla el guardado del historial, MySQL deshace toda la operación.

## Asistencia utilizada

Se usó IA durante la implementación. Una sugerencia fue buscar la clave de confirmación antes de revisar la versión. La prueba P07 comprobó que el envío repetido abre el mismo comprobante. El flujo también compara los datos del envío para rechazar una clave repetida con cantidades distintas.

## Versión probada

Commit `56c5debc1084905f96d0230a502bf88b00a0e5ba`. Las pruebas se ejecutaron con PHP 8.3.33 y MySQL 8.4.3. Las capturas se tomaron con Chrome contra la base de pruebas, separada de la base que abre la vista previa.
