<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = mysqli_real_escape_string($conexion, $_POST['username']);
    $pass = $_POST['password'];
    $query = "SELECT * FROM usuarios WHERE username = '$user' AND password = '$pass'";
    $resultado = mysqli_query($conexion, $query);
    if (mysqli_num_rows($resultado) > 0) {
        $datos = mysqli_fetch_assoc($resultado);
        $_SESSION['usuario'] = $datos['username'];
        header("Location: admin.php");
        exit();
    } else {
        $error = "Credenciales incorrectas.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso — Galería</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Fraunces:ital,wght@0,400;1,400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --bg: #f7f5ff;
            --surface: #ffffff;
            --purple: #7c5cbf;
            --purple-light: #a07de0;
            --pink: #e85d9e;
            --coral: #ff6b6b;
            --text: #1a1333;
            --text-muted: #7a6f9a;
            --border: rgba(124,92,191,0.15);
            --gradient: linear-gradient(135deg, #7c5cbf 0%, #e85d9e 50%, #ff6b6b 100%);
        }
        body {
            background: var(--bg); color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            position: relative; overflow: hidden;
        }
        /* decorative blobs */
        body::before, body::after {
            content: ''; position: fixed; border-radius: 50%;
            filter: blur(80px); pointer-events: none; z-index: 0;
        }
        body::before {
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(124,92,191,.18) 0%, transparent 70%);
            top: -100px; right: -100px;
        }
        body::after {
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(232,93,158,.15) 0%, transparent 70%);
            bottom: -80px; left: -80px;
        }

        .card {
            position: relative; z-index: 1;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            width: 400px;
            box-shadow: 0 20px 60px rgba(124,92,191,0.12), 0 4px 16px rgba(0,0,0,.04);
        }

        .header { text-align: center; margin-bottom: 2.5rem; }
        .logo-ring {
            width: 56px; height: 56px; border-radius: 16px;
            background: var(--gradient);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.6rem; margin: 0 auto 1.2rem;
            box-shadow: 0 8px 24px rgba(124,92,191,0.35);
        }
        .titulo {
            font-family: 'Fraunces', serif;
            font-size: 1.8rem; font-weight: 400;
            color: var(--text); margin-bottom: .3rem;
        }
        .subtitulo {
            font-size: .72rem; font-weight: 500; letter-spacing: .12em;
            text-transform: uppercase; color: var(--text-muted);
        }

        .campo { margin-bottom: 1.3rem; }
        label {
            display: block; font-size: .7rem; font-weight: 600;
            letter-spacing: .06em; text-transform: uppercase;
            color: var(--text-muted); margin-bottom: .5rem;
        }
        input[type=text], input[type=password] {
            width: 100%; background: #faf9ff;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif; font-size: .9rem;
            padding: .8rem 1.1rem;
            outline: none; transition: border-color .2s, box-shadow .2s;
        }
        input:focus {
            border-color: var(--purple);
            box-shadow: 0 0 0 3px rgba(124,92,191,.12);
        }
        input::placeholder { color: rgba(122,111,154,.4); }

        .btn-entrar {
            width: 100%; border: none; border-radius: 12px;
            background: var(--gradient);
            color: white;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .82rem; font-weight: 700;
            letter-spacing: .06em; text-transform: uppercase;
            padding: .95rem;
            cursor: pointer; margin-top: .5rem;
            transition: all .2s;
            box-shadow: 0 4px 20px rgba(124,92,191,0.35);
        }
        .btn-entrar:hover {
            opacity: .9; transform: translateY(-1px);
            box-shadow: 0 8px 28px rgba(124,92,191,0.4);
        }
        .btn-entrar:active { transform: translateY(0); }

        .error {
            font-size: .78rem; font-weight: 500;
            color: #d94f4f;
            background: rgba(217,79,79,.08);
            border: 1px solid rgba(217,79,79,.2);
            border-radius: 10px;
            padding: .75rem 1rem; margin-bottom: 1.3rem;
        }
        .volver {
            display: block; text-align: center; margin-top: 1.5rem;
            font-size: .7rem; font-weight: 500; letter-spacing: .06em;
            color: var(--text-muted); text-decoration: none;
            transition: color .2s;
        }
        .volver:hover { color: var(--purple); }

        .divider {
            height: 1px; background: var(--border);
            margin: 0 auto 2rem; width: 50px;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="header">
        <div class="logo-ring">🖼</div>
        <p class="titulo">Galería</p>
        <div class="divider"></div>
        <p class="subtitulo">Acceso restringido</p>
    </div>

    <?php if(isset($error)) echo "<div class='error'>⚠ $error</div>"; ?>

    <form method="POST">
        <div class="campo">
            <label>Usuario</label>
            <input type="text" name="username" placeholder="Escribe tu usuario" required>
        </div>
        <div class="campo">
            <label>Contraseña</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn-entrar">Entrar →</button>
    </form>
    <a href="index.php" class="volver">← Volver a la galería</a>
</div>
</body>
</html>
