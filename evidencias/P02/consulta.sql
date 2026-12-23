USE frank_reparto_caso02_pruebas;

SELECT p.codigo, p.prioridad, r.demanda, r.unidades, r.faltantes
FROM repartos r JOIN pedidos p ON p.id=r.pedido_id
WHERE r.ola_id=1
ORDER BY p.prioridad,p.registrado_en,p.codigo;
SELECT unidades FROM stock WHERE sede_id=1 AND referencia='CUAD-A4';
SELECT pedido_id, unidades FROM pendientes WHERE ola_id=1 ORDER BY pedido_id;
