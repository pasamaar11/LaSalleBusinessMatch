<div id="directorio" hidden>
    <div class="directorio-barra">
        <label><span>Buscar centro</span><input id="buscar-centro" type="search" placeholder="Centro, ciudad o empresa" autocomplete="off"></label>
        <output id="cuenta-centros" aria-live="polite"></output>
    </div>
    <div class="directorio-columnas" aria-hidden="true"><span>Centro participante</span><span>Empresa</span><span>Stand</span></div>
    <?php foreach ($CENTROS as $slug => $c):
        $puesto = $standDe[$slug] ?? null;
        $empresa = $puesto ? $STANDS[$puesto]['nombre'] : '';
    ?>
    <details class="fila-centro" data-zona="<?= e($c['region']) ?>" data-centro="<?= e($slug) ?>">
        <summary>
            <span class="identidad"><b class="insignia"><?= e($c['siglas']) ?></b><span><strong><?= e($c['nombre']) ?></strong><small><?= e($c['ciudad']) ?> · <?= e($c['comunidad']) ?></small></span></span>
            <span class="col-empresa"><?= e($empresa) ?></span>
            <span class="col-puesto"><b><?= e($puesto ?? '—') ?></b><i aria-hidden="true"></i></span>
        </summary>
        <div class="detalle-centro">
            <span><?= e($empresa ? $empresa . ' · ' . $STANDS[$puesto]['sector'] : 'Pendiente de asignación') ?></span>
            <?php if ($puesto): ?><a href="stands.php#stand-<?= e(strtolower($puesto)) ?>">Ir al stand y votar <span aria-hidden="true">↗</span></a><?php endif; ?>
        </div>
    </details>
    <?php endforeach; ?>
    <p id="sin-centros" hidden>No hay centros que coincidan con la búsqueda y la zona elegida.</p>
</div>
