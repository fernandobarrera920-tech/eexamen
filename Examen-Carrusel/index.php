<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Fraunces:ital,wght@0,300;0,400;1,300;1,400&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --bg: #f7f5ff;
            --surface: #ffffff;
            --purple: #7c5cbf;
            --purple-light: #a07de0;
            --pink: #e85d9e;
            --teal: #0db6a3;
            --coral: #ff6b6b;
            --text: #1a1333;
            --text-muted: #7a6f9a;
            --border: rgba(124,92,191,0.12);
            --gradient: linear-gradient(135deg, #7c5cbf 0%, #e85d9e 50%, #ff6b6b 100%);
        }
        html, body { height: 100%; background: var(--bg); color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif; overflow: hidden; }

        #escena {
            position: fixed; inset: 0;
            display: grid;
            grid-template-columns: 72px 1fr 72px;
            grid-template-rows: 60px 1fr;
            z-index: 1;
        }

        #topbar {
            grid-column: 1 / 4;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 1.5rem;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 2px 16px rgba(124,92,191,0.08);
        }
        .topbar-left { display: flex; align-items: center; gap: 10px; }
        .logo-badge {
            width: 30px; height: 30px; border-radius: 8px;
            background: var(--gradient);
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem;
        }
        #titulo-galeria {
            font-family: 'Fraunces', serif;
            font-size: 1.1rem; font-weight: 400;
            color: var(--text);
        }
        #btn-admin {
            font-size: .68rem; font-weight: 600; letter-spacing: .04em;
            background: var(--gradient);
            color: white;
            padding: .4rem 1rem; border-radius: 20px;
            text-decoration: none; transition: all .2s;
            box-shadow: 0 2px 12px rgba(124,92,191,0.3);
        }
        #btn-admin:hover { opacity: .88; transform: translateY(-1px); }

        #col-izq, #col-der {
            background: var(--surface);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center; gap: 16px;
        }
        #col-izq { border-right: 1px solid var(--border); }
        #col-der { border-left: 1px solid var(--border); }

        #contenedor-ajax {
            position: relative; overflow: hidden;
            background: linear-gradient(135deg, #f0ecff 0%, #fce4f3 100%);
        }
        #contenedor-ajax img {
            position: absolute; inset: 0; width: 100%; height: 100%;
            object-fit: cover; opacity: 0;
            animation: revelar .55s cubic-bezier(.4,0,.2,1) forwards;
        }
        @keyframes revelar {
            from { opacity: 0; transform: scale(1.04); }
            to   { opacity: 1; transform: scale(1); }
        }
        #contenedor-ajax::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(to top, rgba(26,19,51,.55) 0%, transparent 50%);
            pointer-events: none; z-index: 2;
        }
        .estado-msg {
            position: absolute; inset: 0; display: flex;
            align-items: center; justify-content: center;
            font-family: 'Fraunces', serif; font-style: italic;
            font-size: 1.1rem; color: var(--text-muted);
        }
        #info-foto {
            position: absolute; bottom: 1.8rem; left: 50%;
            transform: translateX(-50%);
            text-align: center; z-index: 5; pointer-events: none;
            white-space: nowrap;
        }
        #nombre-foto {
            font-family: 'Fraunces', serif;
            font-size: 1.2rem; font-style: italic; font-weight: 300;
            color: white; letter-spacing: .02em;
            display: block; margin-bottom: .4rem;
            text-shadow: 0 2px 12px rgba(0,0,0,.4);
        }
        #contador {
            display: inline-block;
            font-size: .65rem; font-weight: 700; letter-spacing: .2em;
            text-transform: uppercase; color: white;
            background: rgba(255,255,255,.2);
            backdrop-filter: blur(8px);
            padding: .2rem .7rem; border-radius: 20px;
        }

        .btn-nav {
            width: 40px; height: 40px; border-radius: 12px;
            background: var(--surface); border: 1px solid var(--border);
            color: var(--purple); cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            box-shadow: 0 2px 8px rgba(124,92,191,0.1);
            transition: all .2s;
        }
        .btn-nav:hover {
            background: var(--gradient); color: white; border-color: transparent;
            transform: scale(1.08);
            box-shadow: 0 4px 16px rgba(124,92,191,0.3);
        }

        .label-nav {
            writing-mode: vertical-rl;
            font-size: .52rem; font-weight: 600; letter-spacing: .2em;
            text-transform: uppercase; color: var(--text-muted);
        }
        #col-izq .label-nav { transform: rotate(180deg); }

        #puntos {
            display: flex; flex-direction: column; gap: 8px;
            align-items: center;
        }
        .punto {
            width: 6px; height: 6px; border-radius: 50%;
            background: rgba(124,92,191,0.2);
            transition: background .3s, transform .3s; cursor: pointer;
        }
        .punto.activo {
            background: var(--purple);
            transform: scale(1.4);
            box-shadow: 0 0 0 3px rgba(124,92,191,0.2);
        }
        .punto:hover { background: var(--purple-light); }
    </style>
</head>
<body>
<div id="escena">
    <div id="topbar">
        <div class="topbar-left">
            <div class="logo-badge">🖼</div>
            <span id="titulo-galeria">Galería</span>
        </div>
        <a href="admin.php" id="btn-admin">Panel ↗</a>
    </div>

    <div id="col-izq">
        <button class="btn-nav" id="btn-prev">↑</button>
        <div id="puntos"></div>
        <span class="label-nav">anterior</span>
    </div>

    <div id="contenedor-ajax">
        <div class="estado-msg">Cargando galería…</div>
        <div id="info-foto">
            <span id="nombre-foto"></span>
            <span id="contador">— / —</span>
        </div>
    </div>

    <div id="col-der">
        <button class="btn-nav" id="btn-next">↓</button>
        <span class="label-nav">siguiente</span>
    </div>
</div>

<script>
$(document).ready(function () {
    let total = 0;
    let indiceActual = 0;

    function cargarImagen(index) {
        $.ajax({
            url: 'get_imagenes.php',
            type: 'GET',
            dataType: 'json',
            data: { index: index },
            success: function (data) {
                if (data.total === 0) {
                    $('#contenedor-ajax').html('<div class="estado-msg">No hay imágenes.</div>');
                    return;
                }
                total = data.total;
                indiceActual = data.index;
                const foto = data.imagen;

                if ($('#puntos').children().length !== total) {
                    construirPuntos(total);
                }

                const timestamp = new Date().getTime();
                $('#contenedor-ajax').empty();
                $('#contenedor-ajax').append('<img src="' + foto.ruta + '" id="img-node-' + timestamp + '" alt="' + foto.nombre + '">');
                $('#contenedor-ajax').append(
                    '<div id="info-foto">' +
                        '<span id="nombre-foto">' + foto.nombre + '</span>' +
                        '<span id="contador">' + (indiceActual + 1) + ' / ' + total + '</span>' +
                    '</div>'
                );

                $('.punto').removeClass('activo');
                $('.punto[data-i="' + indiceActual + '"]').addClass('activo');
            },
            error: function () {
                $('#contenedor-ajax').html('<div class="estado-msg">Error al conectar con el servidor.</div>');
            }
        });
    }

    function construirPuntos(n) {
        const $p = $('#puntos').empty();
        for (let i = 0; i < n; i++) {
            $p.append('<div class="punto" data-i="' + i + '"></div>');
        }
        $(document).off('click', '.punto').on('click', '.punto', function () {
            cargarImagen(parseInt($(this).data('i')));
        });
    }

    $('#btn-next').click(function () { cargarImagen((indiceActual + 1) % total); });
    $('#btn-prev').click(function () { cargarImagen((indiceActual - 1 + total) % total); });
    $(document).keydown(function (e) {
        if (e.key === 'ArrowDown' || e.key === 'ArrowRight') $('#btn-next').click();
        if (e.key === 'ArrowUp'   || e.key === 'ArrowLeft')  $('#btn-prev').click();
    });
    cargarImagen(0);
});
</script>
</body>
</html>
