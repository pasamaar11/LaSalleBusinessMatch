<?php
// Cierra la sesion y vuelve a la pagina desde la que se pulso "Salir"
require __DIR__ . '/inc/db.php';

unset($_SESSION['usuario']);
session_regenerate_id(true);
aviso('Has cerrado sesión correctamente.', 'salida');
ir(pagina_segura($_GET['volver'] ?? ''));
