-- Conectarse a papeleria_compas como administrador antes de ejecutar.
-- Instalación inicial: no volver a ejecutar sobre una base ya inicializada.
BEGIN;
CREATE TABLE familias (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL UNIQUE
);
CREATE TABLE articulos (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    referencia VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(120) NOT NULL,
    familia_id BIGINT NOT NULL REFERENCES familias(id) ON DELETE RESTRICT,
    precio NUMERIC(10,2) NOT NULL CHECK (precio >= 0),
    stock INTEGER NOT NULL DEFAULT 0 CHECK (stock >= 0),
    activo BOOLEAN NOT NULL DEFAULT TRUE
);
CREATE TABLE clientes (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telefono VARCHAR(20) NOT NULL DEFAULT ''
);
CREATE TABLE reservas (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    cliente_id BIGINT NOT NULL REFERENCES clientes(id) ON DELETE RESTRICT,
    fecha TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado VARCHAR(12) NOT NULL DEFAULT 'pendiente'
        CHECK (estado IN ('pendiente','preparada','recogida','cancelada')),
    total NUMERIC(12,2) NOT NULL DEFAULT 0 CHECK (total >= 0)
);
CREATE TABLE lineas_reserva (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    reserva_id BIGINT NOT NULL REFERENCES reservas(id) ON DELETE RESTRICT,
    articulo_id BIGINT NOT NULL REFERENCES articulos(id) ON DELETE RESTRICT,
    cantidad INTEGER NOT NULL CHECK (cantidad BETWEEN 1 AND 1000),
    precio_unitario NUMERIC(10,2) NOT NULL CHECK (precio_unitario >= 0),
    UNIQUE (reserva_id, articulo_id)
);
INSERT INTO familias (nombre) VALUES
    ('Escritura'), ('Cuadernos'), ('Archivo'), ('Arte'), ('Tecnología');
INSERT INTO articulos (referencia,nombre,familia_id,precio,stock,activo) VALUES
    ('ESC001','Bolígrafo azul',1,1.25,40,TRUE),
    ('ESC002','Estuche de rotuladores',1,8.90,15,TRUE),
    ('CUA001','Cuaderno A4',2,3.50,30,TRUE),
    ('CUA002','Agenda semanal',2,12.95,12,TRUE),
    ('ARC001','Archivador A4',3,5.75,20,TRUE),
    ('ART001','Acuarelas 12 colores',4,9.80,8,TRUE),
    ('ART002','Pincel plano',4,2.40,0,TRUE),
    ('ESC003','Lápiz bicolor descatalogado',1,0.95,5,FALSE);
INSERT INTO clientes (nombre,apellidos,email,telefono) VALUES
    ('Eva','Martín Soto','eva@example.com','600100101'),
    ('Hugo','Pérez Díaz','hugo@example.com','600100102'),
    ('Nora','López Gil','nora@example.com','600100103');
CREATE INDEX idx_articulos_familia ON articulos(familia_id);
CREATE INDEX idx_reservas_cliente ON reservas(cliente_id);
CREATE INDEX idx_lineas_articulo ON lineas_reserva(articulo_id);
COMMIT;
-- Resultado inicial: 5 familias, 8 artículos, 3 clientes, 0 reservas y 0 líneas.
