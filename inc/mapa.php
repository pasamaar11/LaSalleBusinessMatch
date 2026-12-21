<?php $posiciones = require __DIR__ . '/posiciones.php'; ?>
<div class="vistas-mapa" hidden>
    <button type="button" id="ver-mapa" aria-pressed="true">Mapa</button>
    <button type="button" id="ver-lista" aria-pressed="false">Lista de centros</button>
</div>
<?php require __DIR__ . '/directorio.php'; ?>
<div class="atlas-fichas"><div class="atlas" hidden>
    <div class="mapa-politico" role="group" aria-label="Ciudades participantes en España">
        <img src="assets/espana.svg" alt="Mapa provincial de España con Canarias en recuadro" width="660" height="568">
        <?php foreach ($posiciones as $slug => [$x,$y]): ?>
            <button type="button" class="pin" data-centro="<?= e($slug) ?>" title="<?= e($CENTROS[$slug]['ciudad']) ?>"
                aria-label="<?= e($CENTROS[$slug]['ciudad']) ?>" aria-controls="centro-<?= e($slug) ?>"
                style="left:<?= round($x/660*100,3) ?>%;top:<?= round($y/568*100,3) ?>%"><span></span></button>
        <?php endforeach; ?>
    </div>
    <small>Cartografía provincial · Natural Earth / Highsoft</small>
</div>
