<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/validation.php';
// No usa PostgreSQL. Las actividades sin completar aparecen como PENDIENTE.
$ok = $pendientes = $fallos = 0;
function igual(mixed $actual, mixed $esperado): void {
    if ($actual !== $esperado) throw new RuntimeException('Esperado '.var_export($esperado,true).'; recibido '.var_export($actual,true));
}
function mapaIgual(array $actual, array $esperado): void {
    ksort($actual); ksort($esperado); igual($actual, $esperado);
}
function invalido(callable $fn): void {
    try { $fn(); } catch (ErrorValidacion) { return; }
    throw new RuntimeException('Se esperaba ErrorValidacion.');
}
$pruebas = [
    'Céntimos exactos' => fn()=>igual(centimos('12,95'),1295),
    'Decimal exacto' => fn()=>igual(decimal(1295),'12.95'),
    'Precio negativo' => fn()=>invalido(fn()=>centimos('-1')),
    'Stock cero' => fn()=>igual(entero('0',0),0),
    'Escape HTML' => fn()=>igual(e('<b>'),'&lt;b&gt;'),
    'EJ03 filtros por defecto' => fn()=>mapaIgual(filtrosArticulos([]),['q'=>'','familia'=>'','activo'=>'','orden'=>'nombre','dir'=>'asc','pagina'=>1]),
    'EJ03 orden inválido' => fn()=>invalido(fn()=>filtrosArticulos(['orden'=>'DROP TABLE'])),
    'EJ04 artículo válido' => fn()=>mapaIgual(validarArticulo(['referencia'=>'P01','nombre'=>'Papel','familia_id'=>'1','precio'=>'2,50','stock'=>'0','activo'=>'1']),['referencia'=>'P01','nombre'=>'Papel','familia_id'=>1,'precio'=>'2.50','stock'=>0,'activo'=>true]),
    'EJ04 stock negativo' => fn()=>invalido(fn()=>validarArticulo(['referencia'=>'P01','nombre'=>'Papel','familia_id'=>'1','precio'=>'2.50','stock'=>'-1'])),
    'EJ06 cliente válido' => fn()=>mapaIgual(validarCliente(['nombre'=>' Eva ','apellidos'=>'Soto','email'=>'eva@example.com']),['nombre'=>'Eva','apellidos'=>'Soto','email'=>'eva@example.com','telefono'=>'']),
    'EJ06 email inválido' => fn()=>invalido(fn()=>validarCliente(['nombre'=>'Eva','apellidos'=>'Soto','email'=>'no-valido'])),
    'EJ07 agrupar y ordenar' => fn()=>igual(agruparLineas([['articulo_id'=>'3','cantidad'=>'1'],['articulo_id'=>'1','cantidad'=>'2'],['articulo_id'=>'3','cantidad'=>'4']]),[1=>2,3=>5]),
    'EJ07 omitir fila vacía' => fn()=>igual(agruparLineas([['articulo_id'=>'1','cantidad'=>'2'],['articulo_id'=>'','cantidad'=>'']]),[1=>2]),
    'EJ07 fila incompleta' => fn()=>invalido(fn()=>agruparLineas([['articulo_id'=>'1','cantidad'=>'']])),
    'EJ07 exceso acumulado' => fn()=>invalido(fn()=>agruparLineas([['articulo_id'=>'1','cantidad'=>'600'],['articulo_id'=>'1','cantidad'=>'500']])),
];
foreach ($pruebas as $nombre=>$prueba) {
    try { $prueba(); $ok++; echo "OK: $nombre\n"; }
    catch (Pendiente $e) { $pendientes++; echo "PENDIENTE: $nombre\n"; }
    catch (Throwable $e) { $fallos++; echo "FALLO: $nombre — {$e->getMessage()}\n"; }
}
echo "\nCorrectas: $ok | Pendientes: $pendientes | Fallos: $fallos\n";
exit($fallos > 0 ? 1 : 0);
