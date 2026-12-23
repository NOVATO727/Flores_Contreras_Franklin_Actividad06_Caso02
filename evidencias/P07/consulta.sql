USE frank_reparto_caso02_pruebas;

SELECT ola_id, actor_id, clave, unidades FROM confirmaciones WHERE ola_id=1;
SELECT COUNT(*) AS movimientos FROM movimientos WHERE ola_id=1 AND accion='Confirmar';
SELECT unidades FROM stock WHERE sede_id=1 AND referencia='CUAD-A4';
