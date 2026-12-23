# El reparto se guarda completo o se devuelve todo

Con `empacador_centro` confirmé una ola de 15 unidades. Forcé un error en el historial dentro de la base de pruebas y volví a intentar con la misma clave.

**Esperado.** Esperaba un 500 al fallar y que ni el stock ni la confirmación quedaran guardados. Después esperaba confirmar normalmente.

**Resultado.** El primer envío no dejó cambios. Al retirar el fallo, se guardó un solo comprobante y el stock quedó en 10.

[Salida de la ejecución](salida.txt) · [Consulta de comprobación](consulta.sql) · [Commit probado](../../evidencias.md#versión-probada)
