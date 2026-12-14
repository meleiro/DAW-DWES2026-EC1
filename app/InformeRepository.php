<?php
declare(strict_types=1);
final class InformeRepository {
    public function __construct(private PDO $pdo) {}
    public function porFamilia(): array {
        // TODO EJ09 — LEFT JOIN familias, articulos, lineas_reserva y reservas.
        // Incluye familias sin reservas y excluye las canceladas de AMBAS sumas.
        // Usa SUM(cantidad), SUM(cantidad*precio_unitario), FILTER y COALESCE.
        // Agrupa por f.id,f.nombre y ordena por nombre,id.
        // Devuelve filas con nombre, unidades, importe. Usa el precio histórico.
        throw new Pendiente('EJ09: implementa el informe por familia.');
    }
}
