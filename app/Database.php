<?php
declare(strict_types=1);

function bd(): PDO {
    // TODO EJ01 — Conexión PDO.
    // 1. Usa una variable static para reutilizar la conexión por petición.
    // 2. Comprueba que config/database.local.php existe y carga su array con require.
    // 3. Construye el DSN pgsql:host=...;port=...;dbname=... con esos datos.
    // 4. Crea PDO con usuario y contraseña; activa ERRMODE_EXCEPTION,
    //    FETCH_ASSOC y ATTR_EMULATE_PREPARES=false.
    // 5. Devuelve la conexión. No muestres credenciales ni SQL al navegador.
    // Prueba: ruta Conexión, que ejecuta SELECT current_database(), current_user.
    throw new Pendiente('EJ01: implementa bd() en Database.php.');
}
