<?php
// =====================================================
// destruirsesion.php  →  CERRAR SESIÓN
// Borra los datos, la cookie y la sesión del servidor
// para que no quede nada abierto.
// =====================================================
session_start();

// 1) Vacía los datos de la sesión
$_SESSION = [];

// 2) Borra la cookie de sesión del navegador
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}

// 3) Destruye la sesión en el servidor
session_destroy();

// 4) De regreso al portafolio (ya sin sesión)
header('Cache-Control: no-store');
header('Location: ../index.php');
exit;