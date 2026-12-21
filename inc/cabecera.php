<?php
/* ==========================================================
   CABECERA COMUN DE LAS PAGINAS INTERNAS
   La pagina debe definir antes: $titulo, $descripcion y $css
   ========================================================== */
$usuario = usuario();

$actual = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?> | La Salle Business Match 2027</title>
    <meta name="description" content="<?= e($descripcion) ?>">
    <link rel="icon" type="image/png" href="assets/logo-estrella.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/comun.css">
    <link rel="stylesheet" href="css/<?= e($css) ?>.css">
<link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/cohete.css">
    <script defer src="js/navegacion.js"></script>
</head>
<body>
    <!-- Capa de estrellas animadas del fondo (la rellena js/fondo-estrellas.js) -->
    <div class="fondo" id="fondo" aria-hidden="true"></div>

<?php require __DIR__ . '/menu.php'; ?>
