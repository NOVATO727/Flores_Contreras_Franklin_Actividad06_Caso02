# Prioridades iguales

Usé `empacador_centro`, dejé las tres prioridades en 1 y confirmé con 15 cuadernos.

**Esperado.** Antes de ejecutar, el orden por hora da A8, B6 y C1. C quedaría con 6 pendientes.

**Resultado.** MySQL devolvió A8, B6 y C1. C quedó incompleto en lugar de A. En ambos repartos los tres pedidos recibieron alguna unidad.

[Salida de la ejecución](salida.txt) · [Consulta de comprobación](consulta.sql) · [Commit probado](../../evidencias.md#versión-probada)
