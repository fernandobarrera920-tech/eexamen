<?php
$host = "127.0.0.1";
$port = 5432;
$user = "postgres";
$pass = "tu_password"; // Cambia esto por tu contraseña de PostgreSQL

try {
    // Conectar a postgres (base de datos por defecto) para crear la BD
    $pdo_init = new PDO("pgsql:host=$host;port=$port;dbname=postgres", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // Verificar si la base de datos existe, si no, crearla
    $stmt = $pdo_init->query("SELECT 1 FROM pg_database WHERE datname = 'proyecto_carrusel'");
    if (!$stmt->fetch()) {
        $pdo_init->exec("CREATE DATABASE proyecto_carrusel ENCODING 'UTF8'");
        echo "<p>✔ Base de datos creada.</p>";
    } else {
        echo "<p>✔ Base de datos ya existe.</p>";
    }
    $pdo_init = null;

    // Conectar a la base de datos del proyecto
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=proyecto_carrusel", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    $pdo->exec("SET client_encoding TO 'UTF8'");

    // Crear tabla imagenes
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS imagenes (
            id SERIAL PRIMARY KEY,
            nombre VARCHAR(100),
            ruta VARCHAR(255)
        )
    ");

    // Crear tabla usuarios
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS usuarios (
            id SERIAL PRIMARY KEY,
            username VARCHAR(50),
            password VARCHAR(255)
        )
    ");

    // Insertar usuario admin si no existe
    $stmt = $pdo->query("SELECT 1 FROM usuarios WHERE id = 1");
    if (!$stmt->fetch()) {
        $pdo->exec("INSERT INTO usuarios (username, password) VALUES ('admin', '1234')");
    }

    echo "<p>✔ Tablas verificadas.</p>";
    echo "<p>✔ Usuario admin listo.</p>";

} catch (PDOException $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><title>Instalación</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400&display=swap" rel="stylesheet">
    <style>
        body { background: #0a0a0a; color: #f0ece4; font-family: 'Montserrat', sans-serif;
            min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .box { border: 1px solid rgba(201,168,76,.3); padding: 2.5rem 3rem; max-width: 400px; text-align: center; }
        h2 { color: #c9a84c; font-weight: 300; letter-spacing: .1em; margin-bottom: .8rem; }
        p { color: #b8b0a2; font-size: .85rem; line-height: 1.7; }
        a { display: inline-block; margin-top: 1.5rem; border: 1px solid #c9a84c; color: #c9a84c;
            font-size: .65rem; letter-spacing: .2em; text-transform: uppercase; padding: .6rem 1.4rem;
            text-decoration: none; transition: all .2s; }
        a:hover { background: #c9a84c; color: #0a0a0a; }
    </style>
</head>
<body>
<div class="box">
    <h2>Instalación exitosa</h2>
    <p>Accede con el usuario <strong>admin</strong> y contraseña <strong>1234</strong>.</p>
    <a href="login.php">Ir al login</a>
</div>
</body>
</html>
