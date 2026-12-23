USE frank_reparto_caso02_pruebas;

SELECT id, estado, version FROM olas WHERE id=1;
SELECT ola_id, actor_id, unidades, stock_final FROM confirmaciones WHERE ola_id=1;
SELECT COUNT(*) AS movimientos FROM movimientos WHERE ola_id=1 AND accion='Confirmar';
CALL resumen_reparto(4,1,'2026-12-22','2026-12-22');
