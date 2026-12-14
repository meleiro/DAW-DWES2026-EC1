<?php
declare(strict_types=1);
final class ClienteRepository {
    public function __construct(private PDO $pdo) {}
    public function todos(): array {
        // TODO EJ02 — SELECT id,nombre,apellidos,email,telefono de clientes.
        // Ordena por apellidos, nombre e id. Devuelve fetchAll().
        throw new Pendiente('EJ02: lista los clientes.');
    }
    // Ejemplo resuelto de consulta parametrizada por ID.
    public function buscar(int $id): ?array {
        $st = $this->pdo->prepare('SELECT id,nombre,apellidos,email,telefono FROM clientes WHERE id=:id');
        $st->execute(['id'=>$id]);
        $fila = $st->fetch();
        return $fila === false ? null : $fila;
    }
    public function guardar(?int $id, array $d): int {
        // TODO EJ06 — INSERT o UPDATE de nombre, apellidos, email, telefono.
        // Usa marcadores y RETURNING id; comprueba fetchColumn() !== false.
        // Deja que la restricción UNIQUE detecte correos duplicados.
        throw new Pendiente('EJ06: guarda el cliente.');
    }
}
