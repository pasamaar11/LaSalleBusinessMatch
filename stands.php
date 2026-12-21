<?php
/* ==========================================================
   STANDS: plano de la feria + fichas + voto (solo visitantes)
   ========================================================== */
require __DIR__ . '/inc/db.php';

// Stand al que ya ha votado este visitante (o null)
$miVoto = null;
if (es_visitante()) {
    $miVoto = leer_feria()['stands'][usuario()['id']] ?? null;
}

$titulo = 'Stands';
$descripcion = 'Stands de las empresas simuladas y plano de la feria de La Salle Business Match 2027.';
$css = 'stands';
require __DIR__ . '/inc/cabecera.php';
?>

    <main>
        <section class="cabecera">
            <div class="contenedor">
                <span class="eyebrow">Business Match 2027</span>
                <h1>Stands <span>de la feria</span></h1>
                <p>Elige una zona para ver sus stands y votar por tu favorito.</p>
            </div>
        </section>

        <!-- LISTADO: el filtro funciona con botones de radio y :has() en el CSS -->
        <section class="seccion listado" id="listado">
            <div class="contenedor">
                <div class="encabezado">
                    <span class="eyebrow">Empresas simuladas</span>
                    <h2>Fichas de los stands</h2>
                    <p>Empresas imaginarias de ejemplo. Cada visitante puede votar un único stand.</p>
                </div>

                <!-- Estado del voto de esta persona -->
                <p class="nota-voto">
                    <?php if (!usuario()): ?>
                        <a href="login.php?volver=stands.php">Inicia sesión como visitante</a> para votar.
                    <?php elseif (!es_visitante()): ?>
                        Estás conectado como empresa: las empresas no pueden votar.
                    <?php elseif ($miVoto): ?>
                        Ya has votado por <strong><?= e($STANDS[$miVoto]['nombre']) ?></strong>. Mira cómo va en el <a href="ranking.php">ranking</a>.
                    <?php else: ?>
                        Todavía no has votado. Pulsa "Votar este stand" en tu favorito.
                    <?php endif; ?>
                </p>

                <div class="filtros" role="radiogroup" aria-label="Zona de la feria">
                    <?php foreach ($ZONAS as $z => $zona): ?>
                        <input type="radio" name="zona" id="f-<?= e($z) ?>" <?= $z === 'a' ? 'checked' : '' ?>><label for="f-<?= e($z) ?>"><?= e($zona['nombre']) ?></label>
                    <?php endforeach; ?>
                </div>

                <?php foreach ($ZONAS as $z => $zona): ?>
                <section class="grupo-stands zona-<?= e($zona['color']) ?>" data-zona="<?= e($z) ?>" aria-labelledby="zona-<?= e($z) ?>">
                    <header class="titulo-zona">
                        <h3 id="zona-<?= e($z) ?>"><?= e($zona['nombre']) ?></h3>
                        <p><?= e($zona['desc']) ?></p>
                    </header>
                    <nav class="puestos" aria-label="Puestos de <?= e($zona['nombre']) ?>">
                        <?php foreach ($STANDS as $id => $s): if ($s['zona'] !== $z) continue; ?>
                            <a class="puesto" href="#stand-<?= e(strtolower($id)) ?>" title="<?= e($s['nombre']) ?>"><?= e($id) ?></a>
                        <?php endforeach; ?>
                    </nav>
                    <div class="rejilla">
                    <?php foreach ($STANDS as $id => $s):
                        if ($s['zona'] !== $z) continue;
                        $ancla = 'stand-' . strtolower($id);
                    ?>
                        <article class="stand stand-<?= e($zona['color']) ?>" id="<?= e($ancla) ?>" data-zona="<?= e($s['zona']) ?>">
                            <div class="stand-cabecera">
                                <span class="logo"><?= e(iniciales($s['nombre'])) ?></span>
                                <span class="numero-stand"><?= e($id) ?></span>
                            </div>
                            <h4><?= e($s['nombre']) ?></h4>
                            <small><?= e($s['sector']) ?></small>
                            <p><?= e($s['desc']) ?></p>
                            <dl>
                                <dt>Ubicación</dt><dd><?= e($zona['nombre']) ?> · <?= e($zona['desc']) ?></dd>
                                <dt>Atención</dt><dd><?= e($s['horario']) ?></dd>
                                <dt>Centro</dt><dd><a href="centros.php#centro-<?= e($s['centro']) ?>"><?= e($CENTROS[$s['centro']]['nombre']) ?></a></dd>
                            </dl>

                            <div class="pie-ficha">
                                <?php if ($s['spot']): ?><span class="spot">Con spot</span><?php endif; ?>

                                <?php if ($miVoto === $id): ?>
                                    <span class="voto-hecho">Tu voto</span>
                                <?php elseif (!usuario()): ?>
                                    <a class="voto-boton" href="login.php?volver=<?= e(rawurlencode('stands.php#' . $ancla)) ?>">Iniciar sesión para votar</a>
                                <?php elseif (es_visitante() && !$miVoto): ?>
                                    <form method="post" action="votar.php">
                                        <input type="hidden" name="token" value="<?= e(token()) ?>">
                                        <input type="hidden" name="tipo" value="stand">
                                        <input type="hidden" name="stand" value="<?= e($id) ?>">
                                        <input type="hidden" name="volver" value="stands.php">
                                        <input type="hidden" name="ancla" value="<?= e($ancla) ?>">
                                        <button class="voto-boton" type="submit">Votar este stand</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                </section>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

<script src="js/stands.js"></script>
<?php require __DIR__ . '/inc/pie.php'; ?>
