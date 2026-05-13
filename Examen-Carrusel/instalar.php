<?php
$host = "127.0.0.1"; $port = 3307; $user = "root"; $pass = "";
$conexion_inicial = @mysqli_connect($host, $user, $pass, "", $port);
if (!$conexion_inicial) { die("<p style='color:red'>Error de conexión: " . mysqli_connect_error() . "</p>"); }
$sql_db = "CREATE DATABASE IF NOT EXISTS proyecto_carrusel";
if (mysqli_query($conexion_inicial, $sql_db)) { echo "<p>✔ Base de datos verificada.</p>"; }
mysqli_select_db($conexion_inicial, "proyecto_carrusel");
$tabla_fotos = "CREATE TABLE IF NOT EXISTS imagenes (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(100), ruta VARCHAR(255))";
$tabla_user  = "CREATE TABLE IF NOT EXISTS usuarios (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50), password VARCHAR(255))";
mysqli_query($conexion_inicial, $tabla_fotos);
mysqli_query($conexion_inicial, $tabla_user);
mysqli_query($conexion_inicial, "INSERT IGNORE INTO usuarios (id, username, password) VALUES (1, 'admin', '1234')");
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
