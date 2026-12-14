<?php
declare(strict_types=1);

function filtrosArticulos(array $d): array {
    // TODO EJ03 — Arrays, valores por defecto, if e in_array.
    // Devuelve q (texto <= 120 caracteres), familia ('' o entero positivo),
    // activo ('' / '1' / '0'), orden ('nombre','precio','stock','referencia'),
    // dir ('asc','desc') y pagina (entero >= 1, máximo 100000).
    // Valores por defecto: q/familia/activo '', orden nombre, dir asc, pagina 1.
    // Usa texto(), entero(), longitud() y listas blancas. Rechaza valores inválidos.
    throw new Pendiente('EJ03: normaliza los filtros en validation.php.');
}

function validarArticulo(array $d): array {
    // TODO EJ04 — Validación de formulario y tipos.
    // referencia: texto obligatorio, máximo 20; nombre: obligatorio, máximo 120.
    // familia_id: entero positivo; precio: centimos(texto(...)), máximo 9999999999
    // céntimos; devuelve decimal(céntimos). stock: entero entre 0 y 1000000.
    // activo: '1' o '0', por defecto '0'; devuelve bool.
    // Devuelve un array con las claves referencia,nombre,familia_id,precio,stock,activo.
    throw new Pendiente('EJ04: valida los datos del artículo.');
}

function validarCliente(array $d): array {
    // TODO EJ06 — Recorre un array de límites con foreach.
    // nombre 100, apellidos 120, email 150, telefono 20 caracteres.
    // Todos obligatorios excepto telefono. Usa texto(), longitud() y filter_var
    // con FILTER_VALIDATE_EMAIL. Devuelve exactamente esas cuatro claves.
    throw new Pendiente('EJ06: valida los datos del cliente.');
}

function agruparLineas(array $lineas): array {
    // TODO EJ07 — Arrays asociativos, foreach, ?? y ksort.
    // El formulario envía hasta 3 filas con articulo_id y cantidad (cadenas).
    // Omite solo las filas con AMBOS campos presentes y vacíos. Rechaza filas incompletas.
    // Rechaza más de 3 filas, estructuras que no sean arrays o reserva vacía.
    // Valida IDs positivos y cantidades 1..1000 con entero().
    // Agrupa IDs repetidos sumando cantidades; máximo 1000 por artículo.
    // Ordena por ID numérico. Devuelve [idArticulo => cantidad, ...].
    throw new Pendiente('EJ07: valida y agrupa las líneas.');
}
