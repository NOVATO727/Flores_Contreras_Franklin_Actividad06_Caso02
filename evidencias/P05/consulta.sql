USE frank_reparto_caso02_pruebas;

SELECT id, sede_id, estado FROM olas WHERE id IN (1,2);
CALL resumen_reparto(7,2,'2026-12-22','2026-12-22');
CALL resumen_reparto(7,1,'2026-12-22','2026-12-22');
