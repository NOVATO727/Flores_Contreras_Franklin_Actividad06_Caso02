CREATE DATABASE IF NOT EXISTS frank_reparto_caso02 CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE frank_reparto_caso02;
SOURCE sql/01-esquema.sql
SOURCE sql/02-datos.sql
SOURCE sql/03-resumen.sql
CREATE USER IF NOT EXISTS 'reparto02_app'@'127.0.0.1' IDENTIFIED BY 'Reparto02-solo-local!';
GRANT SELECT, INSERT, UPDATE, DELETE ON frank_reparto_caso02.* TO 'reparto02_app'@'127.0.0.1';
GRANT EXECUTE ON PROCEDURE frank_reparto_caso02.resumen_reparto TO 'reparto02_app'@'127.0.0.1';
CREATE USER IF NOT EXISTS 'reparto02_lectura'@'127.0.0.1' IDENTIFIED BY 'Reparto02-lectura-local!';
GRANT SELECT ON frank_reparto_caso02.cuentas TO 'reparto02_lectura'@'127.0.0.1';
GRANT SELECT ON frank_reparto_caso02.sedes TO 'reparto02_lectura'@'127.0.0.1';
GRANT SELECT ON frank_reparto_caso02.olas TO 'reparto02_lectura'@'127.0.0.1';
GRANT SELECT ON frank_reparto_caso02.pedidos TO 'reparto02_lectura'@'127.0.0.1';
GRANT SELECT ON frank_reparto_caso02.repartos TO 'reparto02_lectura'@'127.0.0.1';
GRANT SELECT ON frank_reparto_caso02.confirmaciones TO 'reparto02_lectura'@'127.0.0.1';
GRANT EXECUTE ON PROCEDURE frank_reparto_caso02.resumen_reparto TO 'reparto02_lectura'@'127.0.0.1';
