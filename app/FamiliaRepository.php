<?php
declare(strict_types=1);
final class FamiliaRepository {
    public function __construct(private PDO $pdo) {}
    public function todos(): array {
        // TODO EJ02 — SELECT id, nombre FROM familias; ordenar por nombre e id.
        // Usa query() y fetchAll(). Devuelve un array de filas asociativas.
        throw new Pendiente('EJ02: lista las familias.');
    }
}
