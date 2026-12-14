# Papelería El Compás
## Proyecto práctico · PHP y acceso a datos
Docente: José Manuel Villar Ferradal

### Contexto y objetivo
El Compás necesita un panel interno para gestionar su catálogo de material escolar y de oficina, registrar clientes y reservar artículos para su recogida en tienda. Desarrolla la lógica de servidor sobre el proyecto base. Debes utilizar PHP 8.2+ de 64 bits, PostgreSQL 15+ y PDO, sin frameworks. El proyecto es local y usa datos ficticios; no se exige autenticación ni despliegue.

La interfaz, las rutas, los formularios, las consultas auxiliares de lectura, las funciones comunes de seguridad y dinero y los scripts SQL se entregan preparados. Completa los métodos y funciones marcados con TODO/EJ01–EJ10; no sustituyas la persistencia por arrays fijos. Conserva los contratos de entrada y salida de los métodos y la separación de responsabilidades.

### Modelo relacional
- `familias(id, nombre)`: clasificación del catálogo, solo consulta.
- `articulos(id, referencia, nombre, familia_id, precio, stock, activo)`: referencia única, precio y stock no negativos.
- `clientes(id, nombre, apellidos, email, telefono)`: correo único, teléfono opcional (cadena vacía).
- `reservas(id, cliente_id, fecha, estado, total)`: estado inicial pendiente, total exacto.
- `lineas_reserva(id, reserva_id, articulo_id, cantidad, precio_unitario)`: una línea por artículo y reserva; conserva el precio histórico.

Una familia tiene muchos artículos, un cliente muchas reservas, una reserva muchas líneas y un artículo puede aparecer en muchas líneas. Las claves foráneas preservan las relaciones. No se permite el borrado físico desde la aplicación.

### Instalación
Sigue el README.md: crea la base `papeleria_compas` con `sql/01_crear_base.sql`, abre Query Tool en la nueva base y ejecuta `02_esquema_datos.sql`, `03_usuario_permisos.sql` (cambia la contraseña) y `04_comprobar.sql`. Copia `config/database.example.php` como `database.local.php`, configura `compas_app` y ejecuta `php -S 127.0.0.1:8000 -t public`. La portada funciona antes de EJ01. La base inicial contiene 5 familias, 8 artículos, 3 clientes y ninguna reserva ni línea. No repitas los scripts de instalación sobre datos existentes.

### Actividades obligatorias

**EJ01 · Conexión PDO** (`app/Database.php`). Carga la configuración local, crea el DSN pgsql, activa excepciones, FETCH_ASSOC y preparaciones nativas. Reutiliza PDO mediante static. La ruta Conexión debe mostrar base y usuario.

**EJ02 · Listados básicos** (`FamiliaRepository.php`, `ClienteRepository.php`). Implementa todos() de ambas clases con SELECT de columnas explícitas, orden estable y fetchAll(). Comprueba las tablas y los desplegables.

**EJ03 · Catálogo y filtros** (`validation.php`, `ArticuloRepository.php`). Normaliza GET: búsqueda por nombre/referencia, familia, activo, orden, dirección y página. Rechaza filtros inválidos. Construye WHERE y parámetros con arrays, implode y condiciones. Usa ILIKE con búsqueda literal de comodines. COUNT y SELECT deben compartir WHERE. JOIN con familias, lista blanca para ORDER BY, LIMIT/OFFSET enteros y 5 filas por página. Conserva los filtros al navegar.

**EJ04 · Alta y edición de artículos** (`validation.php`, `ArticuloRepository.php`). Valida referencia (20), nombre (120), familia positiva, precio exacto 0–99.999.999,99 €, stock entero 0–1.000.000 y activo booleano. Implementa buscar() y guardar(): INSERT/UPDATE parametrizados, RETURNING id; null si buscar no encuentra el registro, NoEncontrado si UPDATE no afecta a ningún registro. No interpolar datos del formulario.

**EJ05 · Baja lógica** (`ArticuloRepository.php`). Implementa desactivar(): UPDATE activo=FALSE por ID, devuelve si afectó una fila. No elimines registros ni líneas históricas. Los artículos inactivos no se ofrecen en reservas.

**EJ06 · Clientes** (`validation.php`, `ClienteRepository.php`). Valida nombre (100), apellidos (120), email (150) y teléfono (20, opcional) mediante foreach, texto y filter_var. Implementa guardar() para alta/edición, RETURNING id y detección de registro inexistente. La BD impide duplicar correos. Reutiliza la validación en EJ10.

**EJ07 · Creación de reservas** (`validation.php`, `ReservaService.php`). Valida cliente y hasta tres filas del formulario; omite solo filas completamente vacías. Agrupa artículos repetidos, ordena por ID, exige cantidades 1–1000 por artículo. En una transacción: inserta cabecera, SELECT FOR UPDATE de cada artículo, comprueba activo y stock, descuenta con UPDATE condicionado, inserta línea con precio de BD, acumula céntimos y actualiza total (NUMERIC(12,2)). Comprueba rowCount, confirma y devuelve ID. Ante Throwable, rollback y relanza. Si falla una línea, nada del pedido debe persistir.

**EJ08 · Estados y cancelación** (`ReservaService.php`). Transiciones: pendiente → preparada o cancelada; preparada → recogida o cancelada; recogida y cancelada son finales. Bloquea la reserva con FOR UPDATE, valida la transición en servidor, repón existencias una sola vez si cancelas (incluso si el artículo está inactivo), actualiza estado y confirma en una transacción. Conserva líneas y total.

**EJ09 · Informe por familia** (`InformeRepository.php`). LEFT JOIN de las cuatro tablas relacionadas, SUM, GROUP BY, FILTER y COALESCE. Incluye todas las familias, incluso sin reservas; excluye canceladas de unidades e importes. Usa precio_unitario, no precio actual. Incluye reservas pendientes: no es un informe de cobros.

**EJ10 · Importación CSV** (`ImportadorCsv.php`). Lee UTF-8 con fgetcsv, separador ;, comillas dobles y BOM opcional. Cabecera exacta nombre;apellidos;email;telefono. Reutiliza validarCliente, INSERT preparado, lotes de 100 registros intentados y SAVEPOINT por registro. Recupera errores de validación y SQLSTATE 22/23 con ROLLBACK TO SAVEPOINT; registra número de registro y motivo. Libera el punto de guardado, confirma lotes y cierra el fichero en finally. Un fallo inesperado revierte el lote actual, no los confirmados. Devuelve aceptadas, rechazadas y errores. Máximo 1 MiB desde la web.

### Pruebas y entrega
Ejecuta `php tests/unidades.php`: las pruebas pendientes deben convertirse en correctas. Consulta `docs/PRUEBAS.md` para los casos de aceptación. Con datos iniciales: Eva reserva ESC001 ×2 y CUA001 ×3, total 13,00 €, stock 38 y 27. Cancelar devuelve 2 y 3 unidades, sin segunda reposición. Un fallo de stock en la segunda línea revierte todo. El CSV original acepta 2 y rechaza 2 (registros 3 y 5); el válido posterior al duplicado debe insertarse. Verifica los datos en pgAdmin.

Entrega ZIP con código, scripts SQL, README de instalación actualizado, informe breve de pruebas (caso, resultado esperado/obtenido y evidencia) y explicación de las decisiones sobre consultas preparadas, transacciones y SAVEPOINT. No incluyas database.local.php ni credenciales reales.

### Rúbrica propuesta (10 puntos)
- EJ01–02: conexión y listados (1,0).
- EJ03: filtros, consultas y paginación (1,5).
- EJ04–06: validación, alta/edición y baja lógica (2,0).
- EJ07: reserva atómica y stock (2,0).
- EJ08: estados y cancelación (1,0).
- EJ09: informe (0,75).
- EJ10: CSV, lotes y SAVEPOINT (1,25).
- Organización, seguridad y evidencias de pruebas (0,5).

Se valorará la claridad de nombres y comentarios, la ausencia de SQL construido con datos sin validar, el uso de tipos y el tratamiento de errores. Duración orientativa: 10–12 horas.
