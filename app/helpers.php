<?php
declare(strict_types=1);

// Infraestructura ya resuelta: estudiar y reutilizar.
class Pendiente extends RuntimeException {}
class ErrorValidacion extends RuntimeException {}
class NoEncontrado extends RuntimeException {}

function e(mixed $v): string {
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function url(string $r, array $p = []): string {
    return 'index.php?' . http_build_query(['r' => $r] + $p);
}
function redirigir(string $r, array $p = []): never {
    header('Location: ' . url($r, $p), true, 303);
    exit;
}
function flash(string $mensaje): void { $_SESSION['flash'] = $mensaje; }
function csrf(): string {
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}
function exigirPost(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Método no permitido.');
    }
    $token = $_POST['csrf'] ?? null;
    if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
        http_response_code(403);
        exit('Token CSRF incorrecto.');
    }
}
function texto(array $d, string $campo): string {
    $v = $d[$campo] ?? '';
    if (!is_string($v)) throw new ErrorValidacion("Campo $campo no válido.");
    return trim($v);
}
function entero(mixed $v, int $min = 1, int $max = PHP_INT_MAX): int {
    if (!is_int($v) && !is_string($v)) throw new ErrorValidacion('Se esperaba un entero.');
    $n = filter_var($v, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
    if ($n === false) throw new ErrorValidacion("Entero fuera de rango ($min a $max).");
    return $n;
}
function longitud(string $v): int {
    $n = preg_match_all('/./us', $v);
    if ($n === false || str_contains($v, "\0")) throw new ErrorValidacion('Texto UTF-8 no válido.');
    return $n;
}
function booleano(mixed $v): bool {
    return in_array($v, [true, 1, '1', 't', 'true'], true);
}
// Dinero exacto en céntimos (PHP de 64 bits), sin floats.
function centimos(string $v): int {
    $v = str_replace(',', '.', trim($v));
    if (!preg_match('/\A([0-9]{1,12})(?:\.([0-9]{1,2}))?\z/', $v, $m)) {
        throw new ErrorValidacion('Precio no válido: usa hasta dos decimales.');
    }
    return (int)$m[1] * 100 + (int)str_pad($m[2] ?? '', 2, '0');
}
function decimal(int $c): string {
    return intdiv($c, 100) . '.' . str_pad((string)($c % 100), 2, '0', STR_PAD_LEFT);
}
function euros(mixed $v): string {
    // Formatea también agregados NUMERIC grandes sin convertir a float.
    $s = (string)$v;
    if (!preg_match('/\A([0-9]+)(?:\.([0-9]{1,2}))?\z/', $s, $m)) return '—';
    return preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $m[1]) . ',' . str_pad($m[2] ?? '', 2, '0') . ' €';
}
function mensajeBD(PDOException $e): string {
    return match ((string)$e->getCode()) {
        '23505' => 'La referencia o el correo ya existe.',
        '23503' => 'El registro relacionado no existe o está en uso.',
        '23514', '23502', '22001', '22003' => 'Un dato incumple los límites de la base de datos.',
        '40001', '40P01' => 'Conflicto concurrente. Vuelve a intentarlo.',
        default => 'No se pudo completar la operación. Revisa el registro del servidor.',
    };
}
function vista(string $archivo, array $variables = []): void {
    extract($variables, EXTR_SKIP);
    require __DIR__ . '/../views/layout.php';
}
