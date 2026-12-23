INSERT INTO sedes VALUES (1,'Centro'),(2,'Sur');
SET @clave_demo='$2y$10$9owBhjneTziiYBw0bH/B4OBuDiQ8nhoW02bQVJgwUqZM.ZDWoavgu';
INSERT INTO cuentas VALUES
    (1,'recolector_centro','Elena Vargas','recolector',1,@clave_demo),
    (2,'empacador_centro','Pablo Salas','empacador',1,@clave_demo),
    (3,'empacador_centro2','Luis Ruiz','empacador',1,@clave_demo),
    (4,'auditoria_centro','Ana Torres','auditoria',1,@clave_demo),
    (5,'recolector_sur','Julia Vega','recolector',2,@clave_demo),
    (6,'empacador_sur','Rosa Medina','empacador',2,@clave_demo),
    (7,'auditoria_sur','Diego Paredes','auditoria',2,@clave_demo);
INSERT INTO stock VALUES (1,'CUAD-A4','Cuaderno A4 rayado',25),(2,'CUAD-A4','Cuaderno A4 rayado',10);
INSERT INTO pedidos VALUES
    (1,1,'CUAD-A4','A',2,'2026-12-22 09:00:00',8),
    (2,1,'CUAD-A4','B',1,'2026-12-22 09:10:00',6),
    (3,1,'CUAD-A4','C',1,'2026-12-22 09:20:00',7),
    (4,2,'CUAD-A4','S-01',1,'2026-12-22 09:00:00',4);
INSERT INTO olas (id,sede_id,referencia,autor_id,fecha) VALUES
    (1,1,'CUAD-A4',1,'2026-12-22'),(2,2,'CUAD-A4',5,'2026-12-22');
INSERT INTO ola_versiones (ola_id,version,documento,recogidas,autor_id,registrada_en) VALUES
    (1,1,'Guía de recolección Centro 001',15,1,'2026-12-22 10:00:00'),
    (2,1,'Guía de recolección Sur 001',4,5,'2026-12-22 10:00:00');
INSERT INTO ola_pedidos VALUES (1,1,1),(1,1,2),(1,1,3),(2,1,4);
