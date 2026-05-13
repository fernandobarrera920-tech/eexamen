<?php
session_start();
include 'db.php';
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }
$stmt = $conexion->query("SELECT * FROM imagenes ORDER BY id DESC");
$resultado = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel — Galería</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Fraunces:ital,wght@0,300;0,400;1,300&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --bg: #f7f5ff;
            --surface: #ffffff;
            --sidebar-bg: #1a1333;
            --purple: #7c5cbf;
            --purple-light: #a07de0;
            --pink: #e85d9e;
            --coral: #ff6b6b;
            --teal: #0db6a3;
            --yellow: #ffc947;
            --text: #1a1333;
            --text-muted: #7a6f9a;
            --border: rgba(124,92,191,0.12);
            --gradient: linear-gradient(135deg, #7c5cbf 0%, #e85d9e 50%, #ff6b6b 100%);
        }
        body {
            background: var(--bg); color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: grid; grid-template-columns: 240px 1fr;
        }

        /* ── SIDEBAR ── */
        #sidebar {
            background: var(--sidebar-bg);
            display: flex; flex-direction: column;
            padding: 0;
            position: sticky; top: 0; height: 100vh;
            overflow-y: auto;
        }
        .sidebar-header {
            padding: 1.8rem 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }
        .sidebar-logo-row { display: flex; align-items: center; gap: 10px; margin-bottom: .3rem; }
        .sidebar-badge {
            width: 34px; height: 34px; border-radius: 10px;
            background: var(--gradient);
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            box-shadow: 0 4px 14px rgba(124,92,191,0.5);
        }
        .sidebar-title {
            font-family: 'Fraunces', serif;
            font-size: 1.15rem; font-weight: 400; color: white;
        }
        .sidebar-subtitle {
            font-size: .6rem; font-weight: 600; letter-spacing: .12em;
            text-transform: uppercase; color: rgba(255,255,255,.35);
            padding-left: 44px;
        }

        .sidebar-nav { flex: 1; padding: 1.5rem 0; }
        .nav-section {
            font-size: .55rem; font-weight: 700; letter-spacing: .16em;
            text-transform: uppercase; color: rgba(255,255,255,.25);
            padding: 0 1.5rem .5rem; margin-top: 1rem;
        }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: .7rem 1.5rem;
            font-size: .78rem; font-weight: 500;
            color: rgba(255,255,255,.55);
            text-decoration: none;
            border-left: 2px solid transparent;
            transition: all .2s;
        }
        .nav-item .nav-icon {
            width: 28px; height: 28px; border-radius: 8px;
            background: rgba(255,255,255,.07);
            display: flex; align-items: center; justify-content: center;
            font-size: .85rem; transition: all .2s;
        }
        .nav-item:hover {
            color: white; border-left-color: var(--purple-light);
            background: rgba(255,255,255,.04);
        }
        .nav-item:hover .nav-icon { background: rgba(124,92,191,.3); }
        .nav-item.danger { color: rgba(255,107,107,.6); }
        .nav-item.danger:hover { color: #ff6b6b; border-left-color: #ff6b6b; }
        .nav-item.danger:hover .nav-icon { background: rgba(255,107,107,.2); }

        .sidebar-sep { height: 1px; background: rgba(255,255,255,.06); margin: .5rem 1.5rem; }

        .sidebar-user {
            padding: 1.2rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,.07);
        }
        .user-row { display: flex; align-items: center; gap: 10px; }
        .user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--gradient);
            display: flex; align-items: center; justify-content: center;
            font-size: .85rem; font-weight: 700; color: white;
        }
        .user-info { line-height: 1.3; }
        .user-name {
            font-size: .82rem; font-weight: 600; color: white; display: block;
        }
        .user-role {
            font-size: .62rem; color: rgba(255,255,255,.35); letter-spacing: .06em;
        }

        /* ── MAIN CONTENT ── */
        #contenido { padding: 2.5rem; overflow-y: auto; }

        .page-header { margin-bottom: 2rem; }
        .page-title {
            font-family: 'Fraunces', serif;
            font-size: 1.7rem; font-weight: 400; color: var(--text);
            margin-bottom: .3rem;
        }
        .page-subtitle {
            font-size: .78rem; color: var(--text-muted);
        }

        /* ── STATS CARDS ── */
        .stats-row { display: flex; gap: 1rem; margin-bottom: 2rem; }
        .stat-card {
            flex: 1; background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px; padding: 1.2rem 1.5rem;
            display: flex; align-items: center; gap: 1rem;
            box-shadow: 0 2px 12px rgba(124,92,191,0.06);
        }
        .stat-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
        }
        .stat-icon.purple { background: rgba(124,92,191,.1); }
        .stat-icon.pink { background: rgba(232,93,158,.1); }
        .stat-icon.teal { background: rgba(13,182,163,.1); }
        .stat-label { font-size: .68rem; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: var(--text-muted); margin-bottom: .2rem; }
        .stat-value { font-size: 1.4rem; font-weight: 700; color: var(--text); }

        /* ── SECTION HEADER ── */
        .section-head {
            display: flex; align-items: center; gap: .8rem;
            margin-bottom: 1.2rem;
        }
        .section-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--gradient);
        }
        .section-label {
            font-size: .7rem; font-weight: 700; letter-spacing: .12em;
            text-transform: uppercase; color: var(--purple);
        }

        /* ── UPLOAD CARD ── */
        .form-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px; padding: 2rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 4px 20px rgba(124,92,191,0.07);
        }
        .grid-form { display: grid; grid-template-columns: 1fr 1fr; gap: 1.2rem; align-items: end; }
        .campo { display: flex; flex-direction: column; gap: .45rem; }
        label {
            font-size: .68rem; font-weight: 600; letter-spacing: .08em;
            text-transform: uppercase; color: var(--text-muted);
        }
        input[type=text], input[type=file] {
            background: #faf9ff;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .88rem; padding: .75rem 1rem;
            outline: none; transition: border-color .2s, box-shadow .2s;
        }
        input:focus {
            border-color: var(--purple);
            box-shadow: 0 0 0 3px rgba(124,92,191,.1);
        }
        input::placeholder { color: rgba(122,111,154,.4); }
        .btn-subir {
            background: var(--gradient); border: none; border-radius: 12px;
            color: white;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .75rem; font-weight: 700;
            letter-spacing: .08em; text-transform: uppercase;
            padding: .8rem 1.8rem;
            cursor: pointer; transition: all .2s;
            box-shadow: 0 4px 16px rgba(124,92,191,0.3);
            white-space: nowrap;
        }
        .btn-subir:hover {
            opacity: .9; transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(124,92,191,0.4);
        }

        /* ── TABLE ── */
        .table-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px; overflow: hidden;
            box-shadow: 0 4px 20px rgba(124,92,191,0.07);
        }
        .tabla-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead {
            background: linear-gradient(135deg, rgba(124,92,191,.05), rgba(232,93,158,.05));
        }
        thead th {
            font-size: .62rem; font-weight: 700; letter-spacing: .12em;
            text-transform: uppercase; color: var(--purple);
            padding: 1rem 1.2rem; text-align: left;
            border-bottom: 1px solid var(--border); font-weight: 600;
        }
        tbody tr { border-bottom: 1px solid rgba(124,92,191,.06); transition: background .15s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: rgba(124,92,191,.03); }
        tbody td { padding: .9rem 1.2rem; font-size: .82rem; color: var(--text-muted); vertical-align: middle; }
        .id-badge {
            display: inline-flex; align-items: center; justify-content: center;
            background: rgba(124,92,191,.1); color: var(--purple);
            border-radius: 6px; padding: .15rem .55rem;
            font-size: .68rem; font-weight: 700;
        }
        .nombre-cell {
            font-family: 'Fraunces', serif; font-style: italic;
            font-size: 1rem; color: var(--text); font-weight: 400;
        }
        .thumb {
            width: 64px; height: 44px; object-fit: cover;
            border-radius: 8px; border: 1px solid var(--border); display: block;
        }
        .btn-eliminar {
            background: rgba(255,107,107,.08);
            border: 1px solid rgba(255,107,107,.25);
            color: #d94f4f;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .65rem; font-weight: 600;
            letter-spacing: .06em; text-transform: uppercase;
            padding: .4rem .9rem; border-radius: 8px;
            text-decoration: none; transition: all .2s;
        }
        .btn-eliminar:hover {
            background: rgba(255,107,107,.15);
            border-color: rgba(255,107,107,.5);
            color: #c00;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo-row">
            <div class="sidebar-badge">🖼</div>
            <span class="sidebar-title">Galería</span>
        </div>
        <span class="sidebar-subtitle">Panel de control</span>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">Navegación</div>
        <a href="index.php" class="nav-item" target="_blank">
            <span class="nav-icon">👁</span> Ver galería
        </a>
        <div class="sidebar-sep"></div>
        <div class="nav-section">Gestión</div>
        <a href="registro_user.php" class="nav-item">
            <span class="nav-icon">👤</span> Nuevo usuario
        </a>
        <div class="sidebar-sep"></div>
        <a href="logout.php" class="nav-item danger">
            <span class="nav-icon">🚪</span> Cerrar sesión
        </a>
    </nav>

    <div class="sidebar-user">
        <div class="user-row">
            <div class="user-avatar"><?= strtoupper(substr(htmlspecialchars($_SESSION['usuario']), 0, 1)) ?></div>
            <div class="user-info">
                <span class="user-name"><?= htmlspecialchars($_SESSION['usuario']) ?></span>
                <span class="user-role">Administrador</span>
            </div>
        </div>
    </div>
</aside>

<!-- MAIN -->
<main id="contenido">
    <div class="page-header">
        <h1 class="page-title">Panel de administración</h1>
        <p class="page-subtitle">Gestiona las imágenes de la galería</p>
    </div>

    <!-- UPLOAD SECTION -->
    <div class="section-head">
        <div class="section-dot"></div>
        <span class="section-label">Subir nueva imagen</span>
    </div>
    <div class="form-card">
        <form action="subir.php" method="POST" enctype="multipart/form-data">
            <div class="grid-form">
                <div class="campo">
                    <label>Nombre en la galería</label>
                    <input type="text" name="nombre_personalizado" placeholder="Ej: Paisaje de montaña" required>
                </div>
                <div class="campo">
                    <label>Archivo de imagen</label>
                    <input type="file" name="imagen" required>
                </div>
                <div></div>
                <button type="submit" class="btn-subir">↑ Subir al carrusel</button>
            </div>
        </form>
    </div>

    <!-- TABLE SECTION -->
    <div class="section-head">
        <div class="section-dot"></div>
        <span class="section-label">Imágenes en la galería</span>
    </div>
    <div class="table-card">
        <div class="tabla-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Vista previa</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($resultado as $row): ?>
                    <tr>
                        <td><span class="id-badge"><?= $row['id'] ?></span></td>
                        <td class="nombre-cell"><?= htmlspecialchars($row['nombre']) ?></td>
                        <td><img src="<?= $row['ruta'] ?>" class="thumb" alt=""></td>
                        <td>
                            <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn-eliminar"
                               onclick="return confirm('¿Eliminar esta imagen?')">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>