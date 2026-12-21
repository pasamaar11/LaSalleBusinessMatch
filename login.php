<?php

require __DIR__ . '/inc/db.php';

$volver = pagina_segura($_POST['volver'] ?? $_GET['volver'] ?? '');
if (usuario()) {
    ir($volver);
}

$errores = [];
$pestana = 'entrar';
$valores = ['nombre' => '', 'email' => '', 'tipo' => 'visitante'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $email = strtolower(trim($_POST['email'] ?? ''));
    $clave = $_POST['clave'] ?? '';
    $valores['email'] = $email;

    if (!token_ok()) {
        $errores[] = 'La sesión ha caducado. Inténtalo de nuevo.';

    } elseif ($accion === 'entrar') {
        $fila = leer_feria()['usuarios'][$email] ?? null;
        if ($fila && password_verify($clave, $fila['password_hash'])) {
            iniciar_sesion($fila);
            aviso('Has iniciado sesión como ' . $fila['nombre'] . '.');
            ir($volver);
        }
        $errores[] = 'Correo o contraseña incorrectos.';

    } elseif ($accion === 'registro') {
        $pestana = 'registro';
        $nombre = trim($_POST['nombre'] ?? '');
        $tipo = $_POST['tipo'] ?? '';
        $valores['nombre'] = $nombre;
        $valores['tipo'] = $tipo === 'empresa' ? 'empresa' : 'visitante';

        if (!in_array($tipo, ['visitante', 'empresa'], true)) {
            $errores[] = 'Elige si te registras como visitante o como empresa.';
        }
        if (!preg_match('/^.{2,60}$/usD', $nombre)) {
            $errores[] = 'El nombre debe tener entre 2 y 60 caracteres.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo electrónico no es válido.';
        }
        if (strlen($clave) < 6) {
            $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
        }
        if ($clave !== ($_POST['clave2'] ?? '')) {
            $errores[] = 'Las contraseñas no coinciden.';
        }

        if (!$errores) {
            $fila = ['tipo' => $tipo,
                'nombre' => $nombre, 'password_hash' => password_hash($clave, PASSWORD_DEFAULT)];
            $guardado = cambiar_feria(function (&$feria) use ($email, &$fila) {
                if (isset($feria['usuarios'][$email])) {
                    return false;
                }
                $ids = array_column($feria['usuarios'], 'id');
                $fila['id'] = $ids ? max($ids) + 1 : 1;
                $feria['usuarios'][$email] = $fila;
                return true;
            });
            if ($guardado) {
                iniciar_sesion($fila);
                aviso('Registro completado. Bienvenido, ' . $nombre . '.');
                ir($volver);
            }
            $errores[] = 'Ese correo ya está registrado. Inicia sesión.';
        }
    }
}

$titulo = 'Acceso';
$descripcion = 'Inicia sesión o regístrate como visitante o empresa en La Salle Business Match 2027.';
$css = 'login';
require __DIR__ . '/inc/cabecera.php';
?>

    <main>
        <section class="cabecera">
            <div class="contenedor">
                <span class="eyebrow">Business Match 2027</span>
                <h1>Acceso <span>a la feria</span></h1>
                <p>Los visitantes pueden votar en los stands y en los concursos. Las empresas tienen su propia cuenta.</p>
            </div>
        </section>

        <section class="seccion acceso-seccion">
            <!-- Las dos pestañas son botones de radio ocultos: al elegir una, el CSS enseña su formulario -->
            <div class="acceso">
                <input type="radio" name="pestana" id="p-entrar" <?= $pestana === 'entrar' ? 'checked' : '' ?>>
                <label for="p-entrar">Iniciar sesión</label>
                <input type="radio" name="pestana" id="p-registro" <?= $pestana === 'registro' ? 'checked' : '' ?>>
                <label for="p-registro">Crear cuenta</label>

                <!-- FORMULARIO: INICIAR SESION -->
                <form class="panel panel-entrar" method="post" action="login.php">
                    <?php if ($errores && $pestana === 'entrar'): ?>
                        <ul class="errores"><?php foreach ($errores as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
                    <?php endif; ?>
                    <input type="hidden" name="token" value="<?= e(token()) ?>">
                    <input type="hidden" name="accion" value="entrar">
                    <input type="hidden" name="volver" value="<?= e($volver) ?>">

                    <label for="e-email">Correo electrónico</label>
                    <input id="e-email" name="email" type="email" autocomplete="email" required value="<?= $pestana === 'entrar' ? e($valores['email']) : '' ?>">

                    <label for="e-clave">Contraseña</label>
                    <input id="e-clave" name="clave" type="password" autocomplete="current-password" required>

                    <button class="boton" type="submit">Entrar</button>
                </form>

                <!-- FORMULARIO: REGISTRO -->
                <form class="panel panel-registro" method="post" action="login.php">
                    <?php if ($errores && $pestana === 'registro'): ?>
                        <ul class="errores"><?php foreach ($errores as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
                    <?php endif; ?>
                    <input type="hidden" name="token" value="<?= e(token()) ?>">
                    <input type="hidden" name="accion" value="registro">
                    <input type="hidden" name="volver" value="<?= e($volver) ?>">

                    <span class="campo-titulo">Me registro como</span>
                    <div class="tipos">
                        <input type="radio" name="tipo" id="t-visitante" value="visitante" <?= $valores['tipo'] === 'visitante' ? 'checked' : '' ?>>
                        <label for="t-visitante">Visitante<small>Puede votar</small></label>
                        <input type="radio" name="tipo" id="t-empresa" value="empresa" <?= $valores['tipo'] === 'empresa' ? 'checked' : '' ?>>
                        <label for="t-empresa">Empresa<small>No puede votar</small></label>
                    </div>

                    <label for="r-nombre">Nombre o nombre de la empresa</label>
                    <input id="r-nombre" name="nombre" type="text" maxlength="60" autocomplete="name" required value="<?= e($valores['nombre']) ?>">

                    <label for="r-email">Correo electrónico</label>
                    <input id="r-email" name="email" type="email" autocomplete="email" required value="<?= $pestana === 'registro' ? e($valores['email']) : '' ?>">

                    <label for="r-clave">Contraseña (mínimo 6 caracteres)</label>
                    <input id="r-clave" name="clave" type="password" minlength="6" autocomplete="new-password" required>

                    <label for="r-clave2">Repite la contraseña</label>
                    <input id="r-clave2" name="clave2" type="password" minlength="6" autocomplete="new-password" required>

                    <button class="boton" type="submit">Crear cuenta</button>
                </form>
            </div>
        </section>
    </main>

<?php require __DIR__ . '/inc/pie.php'; ?>
