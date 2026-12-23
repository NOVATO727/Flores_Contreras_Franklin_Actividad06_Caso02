CREATE TABLE sedes (
    id INT UNSIGNED PRIMARY KEY,
    nombre VARCHAR(40) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE cuentas (
    id INT UNSIGNED PRIMARY KEY,
    usuario VARCHAR(40) NOT NULL UNIQUE,
    nombre VARCHAR(80) NOT NULL,
    rol ENUM('recolector','empacador','auditoria') NOT NULL,
    sede_id INT UNSIGNED NOT NULL,
    clave_hash VARCHAR(255) NOT NULL,
    FOREIGN KEY (sede_id) REFERENCES sedes(id)
) ENGINE=InnoDB;

CREATE TABLE stock (
    sede_id INT UNSIGNED NOT NULL,
    referencia VARCHAR(20) NOT NULL,
    nombre VARCHAR(90) NOT NULL,
    unidades INT UNSIGNED NOT NULL,
    PRIMARY KEY (sede_id, referencia),
    FOREIGN KEY (sede_id) REFERENCES sedes(id)
) ENGINE=InnoDB;

CREATE TABLE pedidos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sede_id INT UNSIGNED NOT NULL,
    referencia VARCHAR(20) NOT NULL,
    codigo VARCHAR(20) NOT NULL,
    prioridad INT UNSIGNED NOT NULL,
    registrado_en DATETIME(6) NOT NULL,
    solicitadas INT UNSIGNED NOT NULL CHECK (solicitadas > 0),
    UNIQUE (sede_id, codigo),
    FOREIGN KEY (sede_id, referencia) REFERENCES stock(sede_id, referencia)
) ENGINE=InnoDB;

CREATE TABLE olas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sede_id INT UNSIGNED NOT NULL,
    referencia VARCHAR(20) NOT NULL,
    autor_id INT UNSIGNED NOT NULL,
    fecha DATE NOT NULL,
    version INT UNSIGNED NOT NULL DEFAULT 1,
    estado ENUM('En revisión','Devuelta','Confirmada') NOT NULL DEFAULT 'En revisión',
    FOREIGN KEY (sede_id, referencia) REFERENCES stock(sede_id, referencia),
    FOREIGN KEY (autor_id) REFERENCES cuentas(id)
) ENGINE=InnoDB;

CREATE TABLE ola_versiones (
    ola_id INT UNSIGNED NOT NULL,
    version INT UNSIGNED NOT NULL,
    documento VARCHAR(100) NOT NULL,
    recogidas INT UNSIGNED NOT NULL CHECK (recogidas > 0),
    autor_id INT UNSIGNED NOT NULL,
    registrada_en DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    PRIMARY KEY (ola_id, version),
    FOREIGN KEY (ola_id) REFERENCES olas(id),
    FOREIGN KEY (autor_id) REFERENCES cuentas(id)
) ENGINE=InnoDB;

CREATE TABLE ola_pedidos (
    ola_id INT UNSIGNED NOT NULL,
    version INT UNSIGNED NOT NULL,
    pedido_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (ola_id, version, pedido_id),
    FOREIGN KEY (ola_id, version) REFERENCES ola_versiones(ola_id, version),
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id)
) ENGINE=InnoDB;

CREATE TABLE confirmaciones (
    ola_id INT UNSIGNED PRIMARY KEY,
    version_documento INT UNSIGNED NOT NULL,
    actor_id INT UNSIGNED NOT NULL,
    clave CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    huella CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    unidades INT UNSIGNED NOT NULL,
    stock_final INT UNSIGNED NOT NULL,
    fecha DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    UNIQUE (actor_id, clave),
    FOREIGN KEY (ola_id, version_documento) REFERENCES ola_versiones(ola_id, version),
    FOREIGN KEY (actor_id) REFERENCES cuentas(id)
) ENGINE=InnoDB;

CREATE TABLE repartos (
    ola_id INT UNSIGNED NOT NULL,
    pedido_id INT UNSIGNED NOT NULL,
    demanda INT UNSIGNED NOT NULL,
    unidades INT UNSIGNED NOT NULL,
    faltantes INT UNSIGNED NOT NULL,
    PRIMARY KEY (ola_id, pedido_id),
    CHECK (unidades + faltantes = demanda),
    FOREIGN KEY (ola_id) REFERENCES confirmaciones(ola_id),
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id)
) ENGINE=InnoDB;

CREATE TABLE pendientes (
    pedido_id INT UNSIGNED PRIMARY KEY,
    ola_id INT UNSIGNED NOT NULL,
    unidades INT UNSIGNED NOT NULL CHECK (unidades > 0),
    FOREIGN KEY (ola_id, pedido_id) REFERENCES repartos(ola_id, pedido_id)
) ENGINE=InnoDB;

CREATE TABLE movimientos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ola_id INT UNSIGNED NOT NULL,
    version_documento INT UNSIGNED NOT NULL,
    actor_id INT UNSIGNED NOT NULL,
    accion ENUM('Enviar','Devolver','Reenviar','Confirmar') NOT NULL,
    motivo VARCHAR(200),
    fecha DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    FOREIGN KEY (ola_id, version_documento) REFERENCES ola_versiones(ola_id, version),
    FOREIGN KEY (actor_id) REFERENCES cuentas(id)
) ENGINE=InnoDB;
