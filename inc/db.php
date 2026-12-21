<?php
session_name('feria' . substr(hash('sha256', __DIR__), 0, 16));
session_start();
require_once __DIR__ . '/datos.php';
require_once __DIR__ . '/almacen.php';

/* ---------- Funciones de ayuda ---------- */

// Escapa texto antes de escribirlo en el HTML (evita inyectar codigo)
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// Persona con la sesion iniciada (o null)
function usuario()
{
    return $_SESSION['usuario'] ?? null;
}

// Solo los visitantes pueden votar
function es_visitante()
{
    $u = usuario();
    return $u !== null && $u['tipo'] === 'visitante';
}

// Guarda la sesion de una persona
function iniciar_sesion($fila)
{
    session_regenerate_id(true);
    $_SESSION['usuario'] = [
        'id'     => (int) $fila['id'],
        'tipo'   => $fila['tipo'],
        'nombre' => $fila['nombre'],
    ];
}

// Codigo secreto de cada formulario (protege contra envios falsos)
function token()
{
    if (empty($_SESSION['token'])) {
        $_SESSION['token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['token'];
}

function token_ok()
{
    return isset($_POST['token'], $_SESSION['token'])
        && hash_equals($_SESSION['token'], $_POST['token']);
}

// Mensaje que se muestra una vez en la siguiente pagina ($tipo: 'ok' o 'error')
function aviso($texto, $tipo = 'ok')
{
    $_SESSION['aviso'] = [$tipo, $texto];
}

function ir($url)
{
    header('Location: ' . $url);
    exit;
}

// Solo se puede volver a paginas de la propia web
function pagina_segura($pagina)
{
    if (is_string($pagina) && preg_match('~^stands\.php#stand-[a-d]-[0-9]{2}$~D', $pagina)) return $pagina;
    $permitidas = ['index.php', 'index.html', 'nosotros.php', 'concursos.php', 'stands.php', 'ranking.php', 'centros.php'];
    return in_array($pagina, $permitidas, true) ? $pagina : 'index.php';
}
