<?php
declare(strict_types=1);
final class ArticuloRepository {
    public function __construct(private PDO $pdo) {}

    public function condiciones(array $f): array {
        // TODO EJ03 — Construye $condiciones y $parametros.
        // q: busca en a.nombre o a.referencia con ILIKE y dos marcadores distintos.
        // Trata %, _ y ! como literales usando ESCAPE '!' y str_replace.
        // familia: a.familia_id; activo: a.activo (true/false como cadenas).
        // Combina con AND usando implode(). Devuelve [$where, $parametros].
        throw new Pendiente('EJ03: construye WHERE y parámetros.');
    }
    public function listar(array $f, int $tam = 5): array {
        // TODO EJ03 — COUNT(*) con las mismas condiciones que el listado.
        // Calcula páginas (mínimo 1), ajusta página y calcula OFFSET.
        // SELECT a.id, a.referencia, a.nombre, a.precio, a.stock, a.activo,
        // f.nombre AS familia FROM articulos a JOIN familias f ON f.id=a.familia_id.
        // Usa una lista blanca de columnas y dirección; desempata por a.id.
        // Enlaza LIMIT/OFFSET como PDO::PARAM_INT; usa parámetros para filtros.
        // Devuelve ['filas'=>..., 'total'=>..., 'pagina'=>..., 'paginas'=>...].
        throw new Pendiente('EJ03: lista y pagina artículos.');
    }
    public function buscar(int $id): ?array {
        // TODO EJ04 — SELECT de los siete campos de articulos por ID.
        // prepare(), execute(), fetch(); devuelve null si no hay fila.
        throw new Pendiente('EJ04: busca el artículo.');
    }
    public function guardar(?int $id, array $d): int {
        // TODO EJ04 — INSERT si id es null; UPDATE ... WHERE id=:id en otro caso.
        // Usa los seis campos validados, convierte activo a 'true'/'false'.
        // RETURNING id en ambas consultas; fetchColumn(); NoEncontrado si false.
        throw new Pendiente('EJ04: guarda el artículo.');
    }
    public function desactivar(int $id): bool {
        // TODO EJ05 — UPDATE activo=FALSE WHERE id=:id; devuelve rowCount()>0.
        // No borres físicamente: el histórico debe conservarse.
        throw new Pendiente('EJ05: implementa la baja lógica.');
    }
    // Ejemplo resuelto: listado auxiliar para el formulario de reservas.
    public function disponibles(): array {
        return $this->pdo->query(
            'SELECT id, referencia, nombre, precio, stock FROM articulos
             WHERE activo=TRUE AND stock>0 ORDER BY nombre,id'
        )->fetchAll();
    }
}
