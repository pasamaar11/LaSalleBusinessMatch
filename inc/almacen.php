<?php
// Los datos se leen como texto. Al abrir el archivo por HTTP, PHP termina antes del JSON.
const CABECERA_DATOS = "<?php exit; __halt_compiler(); ?>\n";

function error_almacen($mensaje)
{
    http_response_code(503);
    header('Content-Type: text/html; charset=UTF-8');
    exit('<p>' . htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') . '</p><a href="index.html">Volver a la feria</a>');
}

function carpetas_feria()
{
    $local = dirname(__DIR__) . '/data';
    $configurada = getenv('FERIA_DATA_DIR');
    if ($configurada !== false && $configurada !== '') return [$configurada];

    $nombre = '/.feria-' . substr(hash('sha256', __DIR__), 0, 20);
    $bases = [getenv('HOME') ?: getenv('USERPROFILE')];
    if (!empty($_SERVER['DOCUMENT_ROOT'])) {
        $raizWeb = realpath($_SERVER['DOCUMENT_ROOT']);
        if ($raizWeb !== false) $bases[] = dirname($raizWeb);
    }
    $rutasPHP = [];
    if (session_module_name() === 'files') {
        // session.save_path también admite el formato "niveles;modo;ruta".
        $partes = explode(';', session_save_path());
        $rutasPHP[] = end($partes);
    }
    $rutasPHP[] = sys_get_temp_dir();
    $privadas = [];
    foreach (array_unique($bases) as $base) {
        if (!$base || !@is_dir($base) || dirname($base) === $base) continue;
        $privadas[] = $base . $nombre;
    }
    foreach ($rutasPHP as $base) {
        if (!$base || !@is_dir($base)) continue;
        $carpeta = rtrim($base, '/\\') . $nombre;
        // Los directorios de sesiones y temporales pueden ser compartidos.
        if (@is_link($carpeta)) continue;
        if (@is_dir($carpeta) && !carpeta_privada_feria($carpeta)) continue;
        $privadas[] = $carpeta;
    }
    // Una vez elegido un almacén alternativo, se conserva en las siguientes peticiones.
    foreach ($privadas as $carpeta) {
        if (@is_file($carpeta . '/feria.php')) return [$carpeta];
    }
    return array_merge([$local], $privadas);
}

function carpeta_privada_feria($carpeta)
{
    if (is_link($carpeta)) return false;
    if (DIRECTORY_SEPARATOR !== '/') return true;
    $permisos = fileperms($carpeta);
    return $permisos !== false && ($permisos & 0077) === 0 &&
        (!function_exists('posix_geteuid') || fileowner($carpeta) === posix_geteuid());
}

function leer_feria()
{
    $carpetas = carpetas_feria();
    $ruta = $carpetas[0] . '/feria.php';
    if (!is_file($ruta)) $ruta = dirname(__DIR__) . '/data/feria.php';
    if (!is_file($ruta)) {
        $ruta = __DIR__ . '/inicio-feria.php';
    }
    $texto = @file_get_contents($ruta);
    // FileZilla puede convertir el salto de línea de la cabecera entre LF y CRLF.
    $cabecera = rtrim(CABECERA_DATOS, "\n");
    if ($texto === false || strncmp($texto, $cabecera, strlen($cabecera)) !== 0) {
        error_almacen('No se puede leer el archivo de la feria. Comprueba los archivos subidos.');
    }
    $feria = json_decode(substr($texto, strlen($cabecera)), true);
    if (!isset($feria['usuarios'], $feria['stands'], $feria['concursos'])) {
        error_almacen('El archivo de datos está incompleto. Recupera la última copia de la feria.');
    }
    return $feria;
}

// Se relee el estado bajo el bloqueo y se reemplaza por completo al terminar la escritura.
function cambiar_feria($cambio)
{
    $bloqueo = false;
    foreach (carpetas_feria() as $carpeta) {
        if (!@is_dir($carpeta) && !@mkdir($carpeta, 0700) && !@is_dir($carpeta)) continue;
        if (strpos(basename($carpeta), '.feria-') === 0 && !carpeta_privada_feria($carpeta)) continue;
        if (!is_writable($carpeta)) continue;
        $bloqueo = @fopen($carpeta . '/feria.lock', 'c');
        if ($bloqueo) break;
    }
    if (!$bloqueo) error_almacen('El servidor no dispone de una carpeta de escritura. Configura FERIA_DATA_DIR con la ruta de una carpeta privada donde PHP pueda guardar las cuentas y los votos.');
    if (!flock($bloqueo, LOCK_EX)) error_almacen('El servidor no ha podido bloquear el almacén. Inténtalo de nuevo.');
    $archivo = $carpeta . '/feria.php';
    $temporal = null;
    try {
        clearstatcache();
        $feria = leer_feria();
        if (!$cambio($feria)) return false;
        $json = json_encode($feria, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            error_almacen('No se pudieron guardar los datos. Revisa los caracteres del formulario.');
        }
        $texto = CABECERA_DATOS . $json;
        $temporal = dirname($archivo) . '/voto-' . bin2hex(random_bytes(12)) . '.php';
        if (@file_put_contents($temporal, $texto) !== strlen($texto) || !@rename($temporal, $archivo)) {
            if (is_file($temporal)) @unlink($temporal);
            error_almacen('No se ha guardado el cambio. Revisa el espacio y el permiso de escritura de PHP en data.');
        }
        return true;
    } finally {
        flock($bloqueo, LOCK_UN);
        fclose($bloqueo);
    }
}
