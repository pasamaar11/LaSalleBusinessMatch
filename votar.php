<?php
/* ==========================================================
   REGISTRA UN VOTO (lo llaman los formularios de stands.php y concursos.php)
   Reglas: hay que haber iniciado sesion, solo votan los visitantes,
   un voto por visitante en los stands y un voto por concurso.
   ========================================================== */
require __DIR__ . '/inc/db.php';

$volver = pagina_segura($_POST['volver'] ?? '');
$ancla = preg_replace('/[^a-z0-9-]/', '', $_POST['ancla'] ?? '');
$destino = $volver . ($ancla !== '' ? '#' . $ancla : '');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !token_ok()) {
    aviso('No se pudo registrar el voto. Inténtalo de nuevo.', 'error');
    ir($volver);
}
if (!usuario()) {
    aviso('Inicia sesión para votar.', 'error');
    ir('login.php?volver=' . $volver);
}
if (!es_visitante()) {
    aviso('Las empresas no pueden votar. Solo votan los visitantes.', 'error');
    ir($destino);
}

$stand = $_POST['stand'] ?? '';
$tipo = $_POST['tipo'] ?? '';
$concurso = $_POST['concurso'] ?? '';
$uid = usuario()['id'];

if (!isset($STANDS[$stand]) || !in_array($tipo, ['stand', 'concurso'], true)) {
    aviso('El voto no es válido.', 'error');
    ir($destino);
}

if ($tipo === 'concurso' && !isset($CONCURSOS[$concurso])) {
    aviso('El concurso no existe.', 'error');
    ir($destino);
}

$guardado = cambiar_feria(function (&$feria) use ($tipo, $uid, $concurso, $stand) {
    if ($tipo === 'stand') {
        if (isset($feria['stands'][$uid])) return false;
        $feria['stands'][$uid] = $stand;
    } else {
        if (isset($feria['concursos'][$uid][$concurso])) return false;
        $feria['concursos'][$uid][$concurso] = $stand;
    }
    return true;
});
if ($guardado) {
    aviso('Voto registrado para ' . $STANDS[$stand]['nombre'] . '.');
} else {
    aviso('Ya has votado aquí. Solo se permite un voto.', 'error');
}
ir($destino);