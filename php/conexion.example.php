<?php
// Copiar como conexion.php y poner la clave propia. Ese archivo no se sube a GitHub.
define("DB_HOST", "localhost");
define("DB_PORT", "3306");
define("DB_NAME", "opiniones");
define("DB_USER", "opiniones_app");
define("DB_PASS", "tu_clave");

function conectar() {
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    return new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}
