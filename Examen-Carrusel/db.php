<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "proyec_carrusel";
$port = 3307; 

$conexion = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Para que acepten nombres con acentos o eñes
mysqli_set_charset($conexion, "utf8");
?>