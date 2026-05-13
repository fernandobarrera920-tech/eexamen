<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal GitHub - FMonroy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .navbar { background: #2c3e50; border-bottom: 4px solid #3498db; }
        .card { border-radius: 15px; border: none; transition: 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .card:hover { transform: scale(1.03); }
        .badge-git { background: #34495e; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark p-3">
    <div class="container">
        <span class="navbar-brand h1">Repositorios de Fernando Monroy</span>
    </div>
</nav>

<div class="container mt-5">
    <div class="row g-4">
        <?php
        $path = "proyectos/";
        $dirs = array_filter(glob($path . '*'), 'is_dir');

        foreach ($dirs as $dir) {
            $name = basename($dir);
            // Color especial si es el de Postgres
            $color = ($name == 'carrusel-postgres') ? 'success' : 'primary';
            $label = ($name == 'carrusel-postgres') ? 'Rama: Postgres' : 'Rama: Main';
            
            echo "
            <div class='col-md-4'>
                <div class='card h-100'>
                    <div class='card-body'>
                        <span class='badge badge-git mb-2'>$label</span>
                        <h5 class='card-title text-$color text-uppercase'>$name</h5>
                        <p class='text-muted small'>Proyecto clonado de GitHub.</p>
                        <hr>
                        <div class='d-grid gap-2'>
                            <a href='$dir/' class='btn btn-$color btn-sm'>Ejecutar Aplicación</a>
                            <a href='https://github.com/fernandobarrera920-tech/$name' target='_blank' class='btn btn-outline-secondary btn-sm'>Ver Repositorio</a>
                        </div>
                    </div>
                </div>
            </div>";
        }
        ?>
    </div>
</div>

</body>
</html>

