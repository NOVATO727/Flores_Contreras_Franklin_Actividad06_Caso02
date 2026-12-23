USE frank_reparto_caso02_pruebas;

SELECT version, documento, recogidas FROM ola_versiones WHERE ola_id=1 ORDER BY version;
SELECT version_documento, actor_id, accion, motivo, fecha FROM movimientos WHERE ola_id=1 ORDER BY id;
