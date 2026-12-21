<?php require __DIR__ . '/inc/db.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Match 2027 · La Salle</title>
    <meta name="keywords" content="La Salle Santoangel, La Salle Santander, Business Match 2027">
    <!-- El logo del instituto como icono de la pestaña -->
    <link rel="icon" type="image/png" href="assets/logo-estrella.png">

    <!-- Tipografía Fredoka (la misma que ya usabais) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Ya NO usamos Bootstrap: sin barra de navegación no hacía falta -->
    <link rel="stylesheet" href="css/styles.css">
<link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/cohete.css">
    <script defer src="js/navegacion.js"></script>
</head>
<body>

<!-- Capa de estrellas animadas del fondo: vacía aquí, la rellena js/main.js -->
<div class="fondo" id="fondo" aria-hidden="true"></div>

<?php require __DIR__ . '/inc/menu.php'; ?>

<main>
    <!-- ============ PANTALLA DE INICIO: la constelación ============ -->
    <section class="inicio" id="inicio">
        <canvas id="galaxia" aria-hidden="true"></canvas>

        <!-- El "escenario" es un cuadrado. Dentro van la estrella, los cables y las 5 secciones.
             Todo se coloca con porcentajes (0-100) para que escale en cualquier pantalla. -->
        <div class="escenario" id="escenario">

            <!-- SVG con coordenadas 0-100: la estrella + (JS añade aquí los cables) -->
            <svg class="cielo" viewBox="0 0 100 100" aria-hidden="true">
                <!-- Los puntos de la estrella son los del logo real (en su cuadrícula de 512 px).
                     translate + scale lo ajustan (la estrella ocupa ahora 76.8 de las 100 unidades) y centran dentro del cuadrado de 100x100 -->
                <g transform="translate(11.6 11.6) scale(0.15)">
                    <polygon class="estrella"
                        points="278,5 315,180 500,172 345,255 450,430 278,325 108,510 210,258 8,120 240,175"/>
                </g>
                <g class="cables" id="cables"></g>
            </svg>

            <!-- Las 5 secciones, una por punta, en el orden en que giran alrededor de la estrella.
                 data-x/data-y = dónde "flota" la etiqueta; data-tx/data-ty = la punta a la que se enchufa su cable. -->
            <nav class="constelacion" aria-label="Secciones principales">
                <a class="nodo" href="centros.php" data-x="87" data-y="19" data-tx="86.6" data-ty="37.4">Centros</a>
                <a class="nodo" href="stands.php" data-x="53" data-y="4" data-tx="53.3" data-ty="12.4">Stands</a>
                <a class="nodo" href="concursos.php" data-x="16" data-y="14" data-tx="12.8" data-ty="29.6">Concursos</a>
                <a class="nodo" href="ranking.php" data-x="19" data-y="96" data-tx="27.8" data-ty="88.1">Rankings</a>
                <a class="nodo" href="nosotros.php" data-x="79" data-y="90" data-tx="79.1" data-ty="76.1">Sobre nosotros</a>
            </nav>
        </div>

        <!-- Título de la feria (h1 = el título principal de la página, bueno para accesibilidad y SEO) -->
        <div class="titulo">
            <h1>La Salle Business Match 2027</h1>
            <p>III Feria Virtual · 3 de febrero de 2027 · 8:30</p>

            <!-- CONTADOR: main.js rellena los números usando los id (dias, horas, minutos, segundos) -->
            <div class="contador" id="contador" role="timer" aria-label="Cuenta atrás hasta el 3 de febrero de 2027 a las 8:30">
                <div class="caja"><strong id="dias">00</strong><small>Días</small></div>
                <div class="caja"><strong id="horas">00</strong><small>Horas</small></div>
                <div class="caja"><strong id="minutos">00</strong><small>Minutos</small></div>
                <div class="caja"><strong id="segundos">00</strong><small>Segundos</small></div>
            </div>
            <!-- Mensaje que sustituye al contador cuando llega la hora (oculto con "hidden" hasta entonces) -->
            <p class="contador-fin" id="contador-fin" hidden>¡La feria ya ha comenzado!</p>
        </div>
        <a class="bajar" href="#programa" aria-label="Bajar al programa de la feria">Programa ↓</a>
    </section>

    <!-- ============ PROGRAMA EN HORIZONTAL (ticker) ============
         Solo escribís UNA copia de las tarjetas: main.js la duplica para que el bucle no tenga saltos. -->
    <section class="programa" id="programa" aria-labelledby="programa-h">
        <h2 id="programa-h">Programa de la feria</h2>
        <div class="ticker" role="region" aria-labelledby="programa-h">
            <ul class="ticker-pista" id="tickerPista">
                <li class="evento"><time>09:00 – 09:15</time><h3>Acto inaugural</h3><p>Bienvenida oficial por videoconferencia.</p></li>
                <li class="evento"><time>09:15 – 10:00</time><h3>Conferencia</h3><p>Charla de emprendimiento con ponente por confirmar.</p></li>
                <li class="evento"><time>10:00 – 13:00</time><h3>Feria Virtual · mañana</h3><p>Reuniones de compraventa entre empresas en los stands.</p></li>
                <li class="evento"><time>15:30 – 18:30</time><h3>Feria Virtual · tarde</h3><p>Segunda ronda de reuniones y negociaciones.</p></li>
                <li class="evento"><time>18:30 – 19:00</time><h3>Clausura</h3><p>Cierre de la feria y anuncio de los ganadores.</p></li>
            </ul>
        </div>
    </section>

    <!-- ============ VÍDEO DE LA SALLE ============ -->
    <section class="video" id="video" aria-labelledby="video-h">
        <h2 id="video-h">La Salle Business Match en un vídeo</h2>
        <!-- Caja 16:9 que mantiene la proporción en cualquier pantalla -->
        <div class="video-marco">
            <video controls playsinline preload="metadata" aria-labelledby="video-h">
                <source src="docs/la_salle_video.mp4" type="video/mp4">
                <a href="docs/la_salle_video.mp4">Abrir el vídeo de La Salle</a>
            </video>
        </div>
    </section>
</main>

<footer class="pie">
    <span>III Feria Virtual La Salle Business Match 2027</span>
    <span>Ideas que conectan. Talento que transforma.</span>
</footer>

<script src="js/main.js"></script>
<script src="js/galaxia.js"></script>
</body>
</html>
