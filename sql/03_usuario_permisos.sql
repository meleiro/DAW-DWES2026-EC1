-- Ejecutar como administrador conectado a papeleria_compas.
-- Cambia la contraseña de ejemplo ANTES de ejecutar y úsala en database.local.php.
-- Si compas_app ya existe, omite CREATE ROLE y verifica su contraseña/permisos.
CREATE ROLE compas_app LOGIN PASSWORD 'CAMBIA_ESTA_CLAVE';
GRANT CONNECT ON DATABASE papeleria_compas TO compas_app;
GRANT USAGE ON SCHEMA public TO compas_app;
GRANT SELECT ON familias TO compas_app;
GRANT SELECT, INSERT, UPDATE ON articulos, clientes, reservas TO compas_app;
GRANT SELECT, INSERT ON lineas_reserva TO compas_app;
GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO compas_app;
-- No se concede DELETE: las bajas de artículos son lógicas.
