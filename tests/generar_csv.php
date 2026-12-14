<?php
declare(strict_types=1);
// Genera un archivo de prueba; no modifica la base de datos.
$ruta = __DIR__ . '/../ejemplos/clientes_205.csv';
$archivo = fopen($ruta,'wb');
if ($archivo === false) throw new RuntimeException('No se pudo crear el archivo.');
try {
    fputcsv($archivo,['nombre','apellidos','email','telefono'],';','"','');
    for ($i=1; $i<=205; $i++) {
        fputcsv($archivo,["Cliente $i",'Prueba lote',"compas$i.lote@example.com",'600000000'],';','"','');
    }
} finally { fclose($archivo); }
echo "Generado: $ruta\n";
