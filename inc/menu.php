<?php
$paginaMenu = basename($_SERVER['SCRIPT_NAME']);
$enlacesMenu = ['index.php'=>'Inicio','centros.php'=>'Centros','stands.php'=>'Stands','concursos.php'=>'Concursos','ranking.php'=>'Rankings','nosotros.php'=>'Sobre nosotros'];
$retornoMenu = pagina_segura($paginaMenu);
?>
<nav class="luna-menu" aria-label="Menú principal">
    <button class="luna-boton" id="lunaBoton" aria-expanded="false" aria-controls="lunaPanel" aria-label="Menú de la feria">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5z"/></svg>
    </button>
    <div class="luna-panel" id="lunaPanel" hidden>
        <?php foreach ($enlacesMenu as $ruta => $nombre): ?>
            <a class="luna-enlace" href="<?= e($ruta) ?>" <?= $paginaMenu === $ruta ? 'aria-current="page"' : '' ?>><?= e($nombre) ?></a>
        <?php endforeach; ?>
        <?php if (usuario()): ?>
            <a class="luna-enlace luna-destacado" href="salir.php?volver=<?= e($retornoMenu) ?>">Cerrar sesión</a>
        <?php else: ?>
            <a class="luna-enlace luna-destacado" href="login.php?volver=<?= e($retornoMenu) ?>">Iniciar sesión / Registro</a>
        <?php endif; ?>
        <p class="luna-titulo">Documentos de la feria</p>
        <?php foreach (['Normas de participación','Guía de participación','Bases del concurso','Otros documentos'] as $documento): ?>
            <span class="luna-enlace" aria-disabled="true"><?= e($documento) ?><small>Próximamente</small></span>
        <?php endforeach; ?>
    </div>
</nav>

<?php
$tour = [
    'index.php' => ['La estrella te orienta', 'Cada punta abre una sección. Vamos a visitar los stands y a descubrir quién va en cabeza.'],
    'stands.php' => ['Elige una zona', 'Prueba los botones A, B, C y D para descubrir las empresas de cada zona.'],
    'ranking.php' => ['Encuentra a tu empresa', 'Mira el podio y pulsa las siglas de una ciudad bajo el buscador para consultar su puesto.'],
];
$paradas = array_keys($tour);
$paso = array_search($paginaMenu, $paradas, true);
?>
<?php if (($_GET['tour'] ?? '') === '1' && $paso !== false): ?>
    <aside class="guia-feria" aria-labelledby="tour-titulo">
        <small>Tour de la feria · <?= $paso + 1 ?> de <?= count($tour) ?></small>
        <h2 id="tour-titulo"><?= e($tour[$paginaMenu][0]) ?></h2>
        <p><?= e($tour[$paginaMenu][1]) ?></p>
        <div>
            <?php if ($paso > 0): ?><a href="<?= e($paradas[$paso - 1]) ?>?tour=1">Atrás</a><?php endif; ?>
            <?php if (isset($paradas[$paso + 1])): ?>
                <a class="tour-avanzar" href="<?= e($paradas[$paso + 1]) ?>?tour=1">Siguiente →</a>
                <a href="<?= e($paginaMenu) ?>">Salir</a>
            <?php else: ?>
                <a class="tour-avanzar" href="<?= e($paginaMenu) ?>">Terminar</a>
            <?php endif; ?>
        </div>
    </aside>
<?php elseif ($paginaMenu === 'index.php'): ?>
    <a class="tour-inicio" href="index.php?tour=1">✦ Tour de la feria</a>
<?php endif; ?>

<?php $aviso = $_SESSION['aviso'] ?? null; unset($_SESSION['aviso']); ?>
<?php if ($aviso): ?>
    <div class="aviso-feria aviso-<?= e($aviso[0]) ?>">
        <span role="status"><?= e($aviso[1]) ?></span>
        <button type="button" aria-label="Descartar aviso">×</button>
    </div>
<?php endif; ?>
