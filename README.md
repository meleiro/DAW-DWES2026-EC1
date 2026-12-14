# Papelería El Compás · proyecto base de aula

**Docente: José Manuel Villar Ferradal**  
PHP 8.2+ (64 bits), PostgreSQL 15+, PDO. Sin frameworks, Composer ni JavaScript obligatorio.

## Qué se entrega

Interfaz HTML/CSS, controlador frontal, ayudantes, firmas de repositorios y servicios, esquema SQL y datos ficticios. Diez ejercicios EJ01–EJ10 dejan pendiente la lógica de PHP y acceso a datos. No hay soluciones ocultas. La portada y el formulario CSV funcionan sin base de datos; las rutas pendientes muestran HTTP 501. No se trata de una aplicación de producción: no hay login ni autorización; úsala solo en local.

## 1. Comprobar PHP y PostgreSQL

Abre una terminal en la carpeta que contiene este README:

```bash
php -v
php --ini
php -r "print_r(PDO::getAvailableDrivers());"
```

Debe aparecer `pgsql`. En Windows, edita el php.ini indicado por `php --ini`, comprueba `extension_dir` y activa `extension=pdo_pgsql` (quita el punto y coma inicial si lo tiene). En macOS/Linux instala o activa el módulo PDO PostgreSQL correspondiente a tu versión de PHP si no está disponible. Reinicia el servidor PHP. Si `php` no se reconoce, añade PHP al PATH. Comprueba que PostgreSQL está arrancado y que puedes conectarte como administrador en pgAdmin. El puerto habitual es 5432; si usas el contenedor de clase con otro puerto, usa el puerto publicado (por ejemplo 55434) en pgAdmin y PHP. No es necesario instalar otra instancia si ya tienes PostgreSQL.

## 2. Crear la base de datos con pgAdmin (instalación nueva)

1. Abre pgAdmin, conecta al servidor PostgreSQL con el usuario administrador (habitualmente `postgres`). Si no aparece el servidor, regístralo con host `127.0.0.1`, puerto real y las credenciales de administrador de tu instalación.
2. En Servers > servidor > Databases > postgres, abre Query Tool. Abre `sql/01_crear_base.sql` con el icono de carpeta y ejecútalo (F5). Contiene solo CREATE DATABASE, fuera de una transacción. Si ya existe `papeleria_compas`, no lo ejecutes de nuevo.
3. Actualiza Databases (Refresh). Selecciona `papeleria_compas`, abre un **nuevo Query Tool** y comprueba `SELECT current_database();`. Debe devolver `papeleria_compas`, no `postgres` ni `recambios_pilatos`.
4. Abre `sql/02_esquema_datos.sql` en ese Query Tool y ejecuta el script completo (F5, sin selección parcial). Crea las cinco tablas, restricciones, índices y datos iniciales en una transacción. Si aparece un error, revisa Messages y ejecuta ROLLBACK si quedó abierta una transacción fallida. No repitas el script si ya se ejecutó correctamente.
5. En la misma base, abre `sql/03_usuario_permisos.sql`. Sustituye `CAMBIA_ESTA_CLAVE` por una contraseña de prácticas propia antes de ejecutar. Si el rol `compas_app` ya existe, omite CREATE ROLE y usa su contraseña existente o cámbiala como administrador. Ejecuta los GRANT. No uses el administrador desde PHP.
6. Ejecuta `sql/04_comprobar.sql`. Debe mostrar 5 familias, 8 artículos, 3 clientes, 0 reservas y 0 líneas. En Schemas > public > Tables, actualiza el árbol y revisa columnas, claves y restricciones.
7. Opcional: registra una segunda conexión en pgAdmin con `compas_app`, base de mantenimiento `papeleria_compas` y su contraseña. Comprueba SELECT; el rol no necesita permisos de creación ni DELETE.

Los scripts no borran ni modifican Recambios Pilatos. Son de instalación inicial, no migraciones repetibles. Si ya existe una base con datos, no la recrees. Los ejemplos de resultados presuponen una instalación nueva.

### Alternativa con psql

Desde la raíz del proyecto (ajusta host, puerto y administrador a tu instalación). Edita primero la contraseña de ejemplo del script 03 en una copia local que no subas a Git.

```bash
psql -h 127.0.0.1 -p 5432 -U postgres -d postgres -v ON_ERROR_STOP=1 -f sql/01_crear_base.sql
psql -h 127.0.0.1 -p 5432 -U postgres -d papeleria_compas -v ON_ERROR_STOP=1 -f sql/02_esquema_datos.sql
psql -h 127.0.0.1 -p 5432 -U postgres -d papeleria_compas -v ON_ERROR_STOP=1 -f sql/03_usuario_permisos.sql
psql -h 127.0.0.1 -p 5432 -U compas_app -d papeleria_compas -v ON_ERROR_STOP=1 -f sql/04_comprobar.sql
```

No incluyas contraseñas reales en comandos ni repositorios. Si editas el script 03, restaura el marcador antes de compartirlo.

## 3. Configurar PHP

Copia `config/database.example.php` como `config/database.local.php` (en la misma carpeta). Windows PowerShell: `Copy-Item config/database.example.php config/database.local.php`. macOS/Linux: `cp config/database.example.php config/database.local.php`.

Edita el archivo local con el host, puerto, base `papeleria_compas`, usuario `compas_app` y contraseña elegida. No lo subas a Git: está en `.gitignore`. No está dentro de public.

## 4. Arrancar y realizar EJ01

```bash
php -S 127.0.0.1:8000 -t public
```

Abre http://127.0.0.1:8000. La portada debe cargar. Pulsa Conexión: al principio aparecerá EJ01 pendiente (HTTP 501). Completa `bd()` en `app/Database.php` siguiendo sus TODO. Vuelve a pulsar Conexión: debe mostrar `papeleria_compas` y `compas_app`. Si falla, revisa el log de la terminal, el puerto, las credenciales y `pdo_pgsql`. No publiques el servidor integrado en Internet. Si el puerto 8000 está ocupado, usa 8001 y cambia la URL.

## 5. Recorrido de trabajo

Consulta `docs/ENUNCIADO.md` (también se entrega en Word) y `docs/PRUEBAS.md`. Completa EJ01 → EJ02 → EJ03 → EJ04 → EJ05 → EJ06 → EJ07 → EJ08 → EJ09 → EJ10. Retira cada `throw new Pendiente(...)` solo cuando implementes ese método. Las vistas y el controlador ya esperan los contratos de los comentarios. Para comprobar funciones PHP sin BD:

```bash
php tests/unidades.php
```

Al inicio: 5 correctas, 10 pendientes, 0 fallos. Al completar las funciones de validación y agrupación: 15 correctas, 0 pendientes, 0 fallos. Las pruebas no sustituyen las de PostgreSQL. Para generar el CSV de 205 clientes: `php tests/generar_csv.php`.

## 6. Estructura

```
app/          Conexión, helpers, validación, repositorios, servicios
config/       Ejemplo de credenciales; copia local excluida de Git
public/       Único directorio servido por HTTP (index.php y CSS)
views/        Plantillas HTML/PHP preparadas
sql/          Creación, datos, rol/permisos y comprobaciones
ejemplos/     CSV de prueba
tests/       Pruebas unitarias y generador CSV
docs/        Enunciado y pruebas de aceptación
```

No cambies los nombres de las rutas, columnas o claves de retorno sin adaptar las vistas. Los datos son ficticios. Los listados auxiliares no están paginados por el tamaño reducido de la práctica. La edición manual de stock se plantea para uso individual en aula; en un sistema multiusuario real se requeriría control de versiones o movimientos de almacén para evitar sobrescribir cambios concurrentes.
