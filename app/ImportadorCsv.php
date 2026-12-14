<?php
declare(strict_types=1);
final class ImportadorCsv {
    public function __construct(private PDO $pdo) {}
    public function importar(string $ruta): array {
        // TODO EJ10 — fopen en rb; controla error y cierra en finally.
        // 1. Retira BOM UTF-8 si existe. Lee con fgetcsv($archivo,0,';','"','').
        // 2. Exige cabecera exacta: nombre;apellidos;email;telefono.
        // 3. Prepara un INSERT reutilizable. Inicializa aceptadas/rechazadas/errores.
        // 4. Recorre registros; abre transacción cada 100 registros intentados.
        // 5. SAVEPOINT fila_csv antes de validar/insertar. Comprueba 4 campos,
        //    cadenas UTF-8 sin NUL, array_combine y validarCliente().
        // 6. Captura ErrorValidacion y PDOException de clases SQLSTATE 22/23;
        //    ROLLBACK TO SAVEPOINT, registra ['registro'=>n,'motivo'=>texto].
        //    Otros errores se relanzan. RELEASE SAVEPOINT tras cada registro.
        // 7. commit cada 100 y del último lote; comprueba feof().
        //    catch exterior: rollback del lote activo y relanza. finally: fclose.
        // 8. Devuelve ['aceptadas'=>int,'rechazadas'=>int,'errores'=>array].
        //    La cabecera es el registro 1 (no necesariamente línea física).
        throw new Pendiente('EJ10: importa clientes por lotes con SAVEPOINT.');
    }
}
