-- Ejecutar en papeleria_compas después de la instalación.
SELECT current_database(), current_user;
SELECT 'familias' AS tabla, COUNT(*) AS registros FROM familias
UNION ALL SELECT 'articulos', COUNT(*) FROM articulos
UNION ALL SELECT 'clientes', COUNT(*) FROM clientes
UNION ALL SELECT 'reservas', COUNT(*) FROM reservas
UNION ALL SELECT 'lineas_reserva', COUNT(*) FROM lineas_reserva;
SELECT a.referencia, a.nombre, f.nombre AS familia, a.precio, a.stock, a.activo
FROM articulos a JOIN familias f ON f.id = a.familia_id ORDER BY a.id;
