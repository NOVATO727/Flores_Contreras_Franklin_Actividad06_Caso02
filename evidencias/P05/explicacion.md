# Centro y Sur trabajan por separado

Entré como `empacador_sur` e intenté abrir y confirmar la ola de Centro. Después confirmé una ola en cada sede y exporté con `auditoria_sur`.

**Esperado.** Esperaba dos rechazos 403 y un CSV limitado a Sur.

**Resultado.** El acceso a Centro dio 403. El CSV de Sur solo mostró el pedido S-01 de su sede.

La sesión guarda el ID de la cuenta. PHP usa ese ID para leer la sede de la cuenta y la compara con la sede registrada en el reparto. Como la cuenta era de Sur y el reparto de Centro, la consulta y la confirmación se rechazaron.

[Salida de la ejecución](salida.txt) · [Consulta de comprobación](consulta.sql) · [Commit probado](../../evidencias.md#versión-probada)
