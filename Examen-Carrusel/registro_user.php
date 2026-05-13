<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nuevo_user = mysqli_real_escape_string($conexion, $_POST['username']);
    $nueva_pass = $_POST['password'];
    $sql = "INSERT INTO usuarios (username, password) VALUES ('$nuevo_user', '$nueva_pass')";
    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('Usuario registrado correctamente'); window.location='admin.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Usuario — Galería</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;1,300&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --negro: #0a0a0a; --oro: #c9a84c; --blanco: #f0ece4; --gris: #1e1e1e; --borde: rgba(201,168,76,.25); }
        body { background: var(--negro); color: var(--blanco); font-family: 'Montserrat', sans-serif;
            min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .caja { width: 340px; }
        .titulo { font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; font-weight: 300;
            letter-spacing: .12em; text-align: center; margin-bottom: .4rem; }
        .linea { width: 40px; height: 1px; background: var(--borde); margin: .8rem auto 1.5rem; }
        .campo { margin-bottom: 1.2rem; }
        label { display: block; font-size: .6rem; letter-spacing: .2em; text-transform: uppercase;
            color: rgba(240,236,228,.4); margin-bottom: .45rem; }
        input { width: 100%; background: var(--gris); border: 1px solid var(--borde); color: var(--blanco);
            font-family: 'Montserrat', sans-serif; font-size: .85rem; padding: .75rem 1rem;
            outline: none; transition: border-color .25s; }
        input:focus { border-color: var(--oro); }
        .btn-guardar { width: 100%; background: none; border: 1px solid var(--oro); color: var(--oro);
            font-family: 'Montserrat', sans-serif; font-size: .65rem; font-weight: 500;
            letter-spacing: .22em; text-transform: uppercase; padding: .85rem;
            cursor: pointer; margin-top: .5rem; transition: all .25s; }
        .btn-guardar:hover { background: var(--oro); color: var(--negro); }
        .volver { display: block; text-align: center; margin-top: 1.2rem;
            font-size: .6rem; letter-spacing: .15em; text-transform: uppercase;
            color: rgba(240,236,228,.3); text-decoration: none; transition: color .2s; }
        .volver:hover { color: var(--blanco); }
    </style>
</head>
<body>
<div class="caja">
    <p class="titulo">Nuevo usuario</p>
    <div class="linea"></div>
    <form method="POST">
        <div class="campo">
            <label>Usuario</label>
            <input type="text" name="username" placeholder="nombre_usuario" required>
        </div>
        <div class="campo">
            <label>Contraseña</label>
            <input type="password" name="password" placeholder="••••••" required>
        </div>
        <button type="submit" class="btn-guardar">Guardar usuario</button>
    </form>
    <a href="admin.php" class="volver">← Volver al panel</a>
</div>
</body>
</html>
