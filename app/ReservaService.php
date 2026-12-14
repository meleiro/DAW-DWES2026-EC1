<?php
declare(strict_types=1);
final class ReservaService {
    public const TRANSICIONES = [
        'pendiente' => ['preparada','cancelada'],
        'preparada' => ['recogida','cancelada'],
        'recogida' => [],
        'cancelada' => [],
    ];
    public function __construct(private PDO $pdo) {}
    // Consultas de lectura resueltas para centrarnos en las transacciones.
    public function listar(): array {
        return $this->pdo->query(
            'SELECT r.id,r.fecha,r.estado,r.total,c.nombre,c.apellidos
             FROM reservas r JOIN clientes c ON c.id=r.cliente_id ORDER BY r.id DESC'
        )->fetchAll();
    }
    public function detalle(int $id): ?array {
        $st = $this->pdo->prepare('SELECT r.id,r.fecha,r.estado,r.total,c.nombre,c.apellidos
            FROM reservas r JOIN clientes c ON c.id=r.cliente_id WHERE r.id=:id');
        $st->execute(['id'=>$id]);
        $reserva = $st->fetch();
        if ($reserva === false) return null;
        $st = $this->pdo->prepare('SELECT a.referencia,a.nombre,l.cantidad,l.precio_unitario
            FROM lineas_reserva l JOIN articulos a ON a.id=l.articulo_id
            WHERE l.reserva_id=:id ORDER BY l.id');
        $st->execute(['id'=>$id]);
        return ['reserva'=>$reserva,'lineas'=>$st->fetchAll()];
    }
    public function crear(int $cliente, array $lineas): int {
        // TODO EJ07 — Validar cliente y agruparLineas() antes de la transacción.
        // 1. beginTransaction(); INSERT reservas(cliente_id) RETURNING id.
        // 2. Prepara SELECT precio,stock,activo ... FOR UPDATE por artículo.
        // 3. Recorre los IDs ordenados: comprueba existencia, activo y stock.
        // 4. UPDATE stock=stock-:cantidad WHERE id=:id AND stock>=:minimo
        //    AND activo=TRUE; comprueba rowCount() === 1.
        // 5. INSERT lineas_reserva con precio leído de BD (no del POST).
        // 6. Acumula centimos(precio)*cantidad, máximo 999999999999 céntimos.
        // 7. UPDATE reservas SET total=decimal(total) (calcula decimal en PHP).
        // 8. commit() y devuelve id; catch Throwable: rollback si procede y throw.
        throw new Pendiente('EJ07: crea la reserva de forma atómica.');
    }
    public function cambiarEstado(int $id, string $nuevo): void {
        // TODO EJ08 — Valida id y estado; abre una transacción.
        // SELECT estado FROM reservas WHERE id=:id FOR UPDATE; 404 si no existe.
        // Comprueba self::TRANSICIONES con in_array(..., true).
        // Si cancelada: recupera artículo y cantidad de cada línea, ordenados por ID.
        // UPDATE articulos SET stock=stock+:cantidad WHERE id=:id; comprueba rowCount.
        // Repón también artículos inactivos. No borres líneas ni cambies el total.
        // UPDATE reservas SET estado=:estado WHERE id=:id; commit.
        // Ante Throwable, rollback y relanza. No permitas cancelar dos veces.
        throw new Pendiente('EJ08: implementa estados y cancelación.');
    }
}
