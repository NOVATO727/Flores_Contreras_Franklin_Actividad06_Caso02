USE frank_reparto_caso02_pruebas;

SELECT id, estado, version FROM olas WHERE id=1;
SELECT unidades FROM stock WHERE sede_id=1 AND referencia='CUAD-A4';
SELECT ola_id, actor_id, clave, unidades FROM confirmaciones WHERE ola_id=1;
SELECT * FROM repartos WHERE ola_id=1;
SELECT * FROM pendientes WHERE ola_id=1;
SELECT actor_id, accion, fecha FROM movimientos WHERE ola_id=1;
