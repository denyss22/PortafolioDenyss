<?php
session_start();

// Sin sesión: se manda al formulario de inicio de sesión
if (!isset($_SESSION['usuario'])) {
    header('Location: sesion/formularios.php?aviso=pdf');
    exit;
}

// Si la cuenta fue dada de baja, se le quita la sesión y no se entrega el PDF
require __DIR__ . '/sesion/conexion.php';
$st = $pdo->prepare('SELECT estado FROM usuarios WHERE id = ?');
$st->execute([$_SESSION['usuario']['id']]);
$cuenta = $st->fetch();
if (!$cuenta || (int)$cuenta['estado'] !== 1) {
    unset($_SESSION['usuario']);
    header('Location: sesion/formularios.php?aviso=baja');
    exit;
}

// basename() evita rutas como ../../algo
$archivo = basename($_GET['archivo'] ?? '');
$ruta    = __DIR__ . '/pdf/' . $archivo;

if (strtolower(pathinfo($archivo, PATHINFO_EXTENSION)) !== 'pdf' || !is_file($ruta)) {
    http_response_code(404);
    exit('Archivo no encontrado.');
}

header('Content-Type: application/pdf');
header('Content-Length: ' . filesize($ruta));
header('Content-Disposition: inline');   // El nombre al descargar lo elige la ventana de tu JS
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($ruta);