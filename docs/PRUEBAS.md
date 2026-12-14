# Pruebas de aceptación

Realiza las pruebas en una base de prácticas. Los resultados numéricos suponen datos iniciales sin cambios previos; si has editado precios o stock, anota los valores reales. No borres datos para repetir pruebas: usa nuevas reservas o correos de prueba. `sql/04_comprobar.sql` permite revisar los recuentos.

| Ejercicio | Prueba | Resultado esperado |
|---|---|---|
| EJ01 | Conexión desde la web | papeleria_compas / compas_app |
| EJ02 | Familias y clientes | 5 familias y 3 clientes |
| EJ03 | Catálogo sin filtros | 8 artículos; 5 en primera página y 3 en segunda |
| EJ03 | Familia Escritura + activos | ESC001 y ESC002; no ESC003 |
| EJ03 | Buscar cuaderno | CUA001; texto inexistente: 0 resultados |
| EJ03 | Orden precio asc/desc; página 999 | Orden estable; última página válida |
| EJ03 | q con % o _ | Se busca el carácter literal; no actúa como comodín |
| EJ04 | Alta PAP001, Papel reciclado, familia Archivo, 4,25 €, stock 10 | Alta correcta y precio 4.25 en BD |
| EJ04 | Editar precio; referencia duplicada; stock negativo | Edición correcta; rechazos sin cambios |
| EJ05 | Desactivar PAP001 | activo=false, fila conservada; no sale en reservas |
| EJ06 | Alta y edición de cliente; correo repetido | Guardado correcto y duplicado rechazado |
| EJ07 | Eva, ESC001 x2 y CUA001 x3 | Total 13,00 €; stocks 38 y 27 |
| EJ07 | ESC001 x1 + ESC001 x2 | Una línea de 3 unidades; 3,75 € |
| EJ07 | ESC001 x1 + ART001 x1000 | Error; cabecera, líneas y stock sin cambios |
| EJ07 | Fila incompleta, cantidad 0, artículo inactivo | Error sin cambios |
| EJ08 | Cancelar reserva de 13 € | Reposición +2 y +3; conserva total y líneas |
| EJ08 | Cancelar otra vez o cancelar recogida | Error; stock sin segunda reposición |
| EJ08 | Pendiente → preparada → recogida | Estado final; stock no cambia |
| EJ09 | Solo reserva de 13 € sin cancelar | Escritura 2 / 2,50 €; Cuadernos 3 / 10,50 €; resto 0 |
| EJ09 | Cancelar esa reserva | Sus unidades e importes desaparecen; familias siguen visibles |
| EJ10 | ejemplos/clientes.csv | 2 aceptadas, 2 rechazadas (registros 3 y 5) |
| EJ10 | Repetir CSV | 0 aceptadas, 4 rechazadas |
| EJ10 | cabecera_incorrecta.csv | Rechazo completo sin inserciones |
| EJ10 | campo_entrecomillado.csv | Apellidos Pérez; García como un solo campo |
| EJ10 | 205 registros nuevos | 205 aceptadas; commits 100/100/5 |

## Consultas de comprobación

```sql
SELECT id,referencia,precio,stock,activo FROM articulos ORDER BY id;
SELECT id,cliente_id,estado,total FROM reservas ORDER BY id DESC;
SELECT reserva_id,articulo_id,cantidad,precio_unitario FROM lineas_reserva ORDER BY reserva_id,id;
SELECT id,nombre,apellidos,email FROM clientes ORDER BY id DESC;
```

Para probar transiciones no ofrecidas por la vista, usa el servicio en un script local de pruebas que cargue helpers, Database y ReservaService. No uses una base real. Para probar concurrencia, abre dos sesiones SQL en pgAdmin: una bloquea la fila de un artículo con SELECT ... FOR UPDATE y la otra intenta actualizarla. Termina ambas con ROLLBACK; observa la espera sin modificar datos. Para comprobar que dos cancelaciones no duplican el stock, usa dos peticiones concurrentes al servicio en una base de pruebas; una debe tener éxito y la otra rechazar la transición (o informar conflicto concurrente).

Para verificar los lotes CSV, añade temporalmente un error_log antes de cada commit con el contador, sin registrar datos personales. Un error inesperado revierte el lote activo, no los ya confirmados. Retira el log de prueba al entregar.
