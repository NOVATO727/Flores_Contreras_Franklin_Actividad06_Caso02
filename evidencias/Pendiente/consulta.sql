USE frank_reparto_caso02_pruebas;

SELECT * FROM pendientes WHERE pedido_id=1;
SELECT ola_id, demanda, unidades, faltantes FROM repartos WHERE pedido_id=1 ORDER BY ola_id;
CALL resumen_reparto(4,1,'2026-12-22','2026-12-22');
