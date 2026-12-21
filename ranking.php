<?php
require __DIR__ . '/inc/db.php';

// Las claves del formulario coinciden con las que se guardan al votar.
$categorias = ['stands' => 'Stands más votados'];
foreach ($CONCURSOS as $clave => $concurso) {
    $categorias[$clave] = $concurso['titulo'];
}
$categoria = $_GET['categoria'] ?? 'stands';
if (!is_string($categoria) || !isset($categorias[$categoria])) {
    $categoria = 'stands';
}
$feria = leer_feria();
$votos = array_count_values($categoria === 'stands' ? $feria['stands'] : array_column($feria['concursos'], $categoria));
$lista = [];
foreach ($STANDS as $id => $stand) {
    $centro = $CENTROS[$stand['centro']];
    $lista[] = ['id' => $id, 'nombre' => $stand['nombre'], 'ciudad' => $centro['ciudad'],
        'siglas' => $centro['siglas'], 'votos' => $votos[$id] ?? 0];
}
usort($lista, function ($a, $b) {
    return ($b['votos'] <=> $a['votos']) ?: strcmp($a['nombre'], $b['nombre']);
});
$hayVotos = array_sum(array_column($lista, 'votos')) > 0;
$titulo = 'Rankings';
$descripcion = 'Podio y posiciones de las empresas de la feria.';
$css = 'ranking';
require __DIR__ . '/inc/cabecera.php';
?>
<main class="clasificacion">
    <div class="fiesta-exterior" aria-hidden="true">
        <i></i><i></i><i></i><i></i>
    </div>
    <section class="escenario-podio" aria-labelledby="titulo-podio">
        <div class="orbita" aria-hidden="true"></div>
        <div class="supernova nova-izquierda" aria-hidden="true"></div>
        <div class="supernova nova-derecha" aria-hidden="true"></div>
        <div class="confeti" aria-hidden="true"></div>
        <header>
            <p class="edicion">La Salle Business Match · 2027</p>
            <h1 id="titulo-podio">Podio de la feria</h1>
            <form method="get" class="categorias">
                <?php if (($_GET['tour'] ?? '') === '1'): ?><input type="hidden" name="tour" value="1"><?php endif; ?>
                <label for="categoria">Clasificación</label>
                <select id="categoria" name="categoria">
                    <?php foreach ($categorias as $clave => $nombre): ?>
                        <option value="<?= e($clave) ?>" <?= $categoria === $clave ? 'selected' : '' ?>><?= e($nombre) ?></option>
                    <?php endforeach; ?>
                </select>
                <button>Ver</button>
            </form>
        </header>
        <?php if (!$hayVotos): ?><p>Aún no se han registrado votos en esta categoría.</p><?php endif; ?>
        <ol class="podio" aria-label="Tres primeros puestos">
            <?php foreach ([1, 2, 3] as $puesto):
                $empresa = !empty($lista[$puesto - 1]['votos']) ? $lista[$puesto - 1] : null; ?>
                <li class="escalon puesto-<?= $puesto ?>">
                    <div class="insignia" aria-hidden="true">&#10022;</div>
                    <strong><?= $empresa ? e($empresa['nombre']) : 'Por decidir' ?></strong>
                    <small><?= $empresa ? $empresa['votos'] . ($empresa['votos'] === 1 ? ' voto' : ' votos') : 'Sin votos' ?></small>
                    <div class="pedestal"><?= $puesto ?><sup>º</sup></div>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>
    <section class="consulta">
        <h2><label for="empresa">Busca tu empresa</label></h2>
        <input type="search" id="empresa" placeholder="Ciudad, empresa o stand" autocomplete="off">
        <div class="siglas-ciudades" role="group" aria-label="Buscar por siglas de ciudad">
            <?php foreach ($CENTROS as $centro): ?>
                <button type="button" data-siglas="<?= e($centro['siglas']) ?>" aria-pressed="false"
                    aria-label="<?= e($centro['siglas'] . ' · ' . $centro['ciudad']) ?>" title="<?= e($centro['ciudad']) ?>"><?= e($centro['siglas']) ?></button>
            <?php endforeach; ?>
        </div>
        <div aria-live="polite" id="resultados"></div>
    </section>
</main>
<script type="application/json" id="clasificados"><?= json_encode($lista, JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script src="js/ranking.js"></script>
<?php require __DIR__ . '/inc/pie.php'; ?>
