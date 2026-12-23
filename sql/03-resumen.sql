DELIMITER //
CREATE PROCEDURE resumen_reparto(IN p_cuenta INT UNSIGNED, IN p_sede INT UNSIGNED, IN p_desde DATE, IN p_hasta DATE)
READS SQL DATA
SQL SECURITY INVOKER
BEGIN
    WITH reparto_filtrado AS (
        SELECT s.nombre AS sede, o.fecha, o.id AS ola, p.codigo AS pedido,
               SUM(r.unidades) OVER (PARTITION BY p.id) AS unidades,
               r.faltantes,
               ROW_NUMBER() OVER (PARTITION BY p.id ORDER BY c.fecha DESC, o.id DESC) AS orden
        FROM repartos r
        JOIN confirmaciones c ON c.ola_id=r.ola_id
        JOIN pedidos p ON p.id=r.pedido_id
        JOIN olas o ON o.id=r.ola_id
        JOIN sedes s ON s.id=o.sede_id
        JOIN cuentas a ON a.id=p_cuenta AND a.rol='auditoria' AND a.sede_id=o.sede_id
        WHERE (p_sede IS NULL OR o.sede_id=p_sede)
          AND (p_desde IS NULL OR o.fecha>=p_desde)
          AND (p_hasta IS NULL OR o.fecha<=p_hasta)
    )
    SELECT sede, fecha, ola, pedido, unidades+faltantes AS demanda, unidades, faltantes
    FROM reparto_filtrado
    WHERE orden=1
    ORDER BY fecha, ola, pedido;
END//
DELIMITER ;
