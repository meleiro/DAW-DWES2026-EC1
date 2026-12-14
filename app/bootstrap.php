<?php
declare(strict_types=1);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
if (!session_start()) { http_response_code(500); exit('No se pudo iniciar la sesión.'); }
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
foreach (['helpers','Database','validation','FamiliaRepository','ArticuloRepository',
          'ClienteRepository','ReservaService','InformeRepository','ImportadorCsv'] as $modulo) {
    require_once __DIR__ . '/' . $modulo . '.php';
}
