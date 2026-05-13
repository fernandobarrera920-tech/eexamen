<?php
$host = "127.0.0.1";
$port = 5432;
$db   = "proyecto_carrusel";
$user = "postgres";
$pass = "Fer1928#"; // Cambia esto por tu contraseña de PostgreSQL

try {
    $conexion = new PDO(
        "pgsql:host=$host;port=$port;dbname=$db",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    $conexion->exec("SET client_encoding TO 'UTF8'");
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
