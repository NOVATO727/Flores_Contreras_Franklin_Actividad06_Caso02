# El mismo envío abre el mismo comprobante

Con `empacador_centro` confirmé la ola, repetí el mismo envío y luego cambié las unidades usando la misma clave.

**Esperado.** La repetición debía abrir el comprobante anterior. Cambiar los datos debía dar 409.

**Resultado.** Se abrió el comprobante #1 en ambos envíos iguales. El envío cambiado dio 409 y solo quedó un movimiento.

[Salida de la ejecución](salida.txt) · [Consulta de comprobación](consulta.sql) · [Commit probado](../../evidencias.md#versión-probada)
