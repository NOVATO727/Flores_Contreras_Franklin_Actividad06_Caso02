CREATE DATABASE IF NOT EXISTS frank_reparto_caso02_pruebas CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE frank_reparto_caso02_pruebas;
SOURCE sql/01-esquema.sql
SOURCE sql/02-datos.sql
SOURCE sql/03-resumen.sql
CREATE USER IF NOT EXISTS 'reparto02_lectura'@'127.0.0.1' IDENTIFIED BY 'Reparto02-lectura-local!';
GRANT SELECT ON frank_reparto_caso02_pruebas.cuentas TO 'reparto02_lectura'@'127.0.0.1';
GRANT SELECT ON frank_reparto_caso02_pruebas.sedes TO 'reparto02_lectura'@'127.0.0.1';
GRANT SELECT ON frank_reparto_caso02_pruebas.olas TO 'reparto02_lectura'@'127.0.0.1';
GRANT SELECT ON frank_reparto_caso02_pruebas.pedidos TO 'reparto02_lectura'@'127.0.0.1';
GRANT SELECT ON frank_reparto_caso02_pruebas.repartos TO 'reparto02_lectura'@'127.0.0.1';
GRANT SELECT ON frank_reparto_caso02_pruebas.confirmaciones TO 'reparto02_lectura'@'127.0.0.1';
GRANT EXECUTE ON PROCEDURE frank_reparto_caso02_pruebas.resumen_reparto TO 'reparto02_lectura'@'127.0.0.1';
