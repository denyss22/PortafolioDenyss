<?php
// =====================================================
// registro.php  →  CREAR CUENTA
// =====================================================
session_start();
require 'conexion.php';

// Token contra ataques CSRF
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$mensaje = '';
$nombre  = '';
$email   = '';

// Si llegó porque intentó abrir un PDF sin tener sesión
if (($_GET['aviso'] ?? '') === 'pdf') {
    $_SESSION['volver'] = '../index.php#actividades';
    $mensaje = 'Inicia sesión o regístrate para ver y descargar los PDF.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $email     = strtolower(trim($_POST['email'] ?? ''));
    $pass      = $_POST['password'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $mensaje = 'El formulario expiró. Recarga la página.';
    } elseif ($nombre === '') {
        $mensaje = 'Escribe tu nombre.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = 'El email no es válido.';
    } elseif (strlen($pass) < 6) {
        $mensaje = 'La contraseña debe tener al menos 6 caracteres.';
    } elseif ($pass !== $confirmar) {
        $mensaje = 'Las contraseñas no coinciden.';
    } else {
        $st = $pdo->prepare('SELECT id, estado FROM usuarios WHERE email = ?');
        $st->execute([$email]);
        $existe = $st->fetch();

        if ($existe) {
            // Si la cuenta está dada de baja, tampoco puede volver a registrarse
            $mensaje = ((int)$existe['estado'] !== 1)
                ? 'Esta cuenta fue dada de baja y no puede volver a registrarse.'
                : 'Ese email ya está registrado. Inicia sesión.';
        } else {
            $st = $pdo->prepare('INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)');
            $st->execute([$nombre, $email, password_hash($pass, PASSWORD_DEFAULT)]);

            // Al registrarse, la sesión queda iniciada
            session_regenerate_id(true);
            $_SESSION['usuario'] = ['id' => $pdo->lastInsertId(), 'nombre' => $nombre, 'id_rol' => 2];

            $destino = $_SESSION['volver'] ?? '../index.php';
            unset($_SESSION['volver']);
            header('Location: ' . $destino);
            exit;
        }
    }
}

// Las pestañas conservan el aviso de "inicia sesión para ver los PDF"
$qs = isset($_SESSION['volver']) ? '?aviso=pdf' : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta | Portafolio</title>
    <link rel="stylesheet" href="estilo-sesion.css">
</head>
<body>
    <main class="caja">

    <?php if (isset($_SESSION['usuario'])): ?>

        <h1>¡Hola, <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>!</h1>
        <p class="texto">Ya tienes la sesión iniciada.</p>
        <div class="botones">
            <a class="btn btn-cancelar" href="../index.php">Volver</a>
            <a class="btn btn-enviar" href="destruirsesion.php">Cerrar sesión</a>
        </div>

    <?php else: ?>

        <nav class="tabs">
            <a class="tab activo" href="registro.php<?= $qs ?>">Regístrame</a>
            <a class="tab" href="formularios.php<?= $qs ?>">Iniciar Sesión</a>
        </nav>

        <h1>Crear cuenta</h1>

        <form method="post" action="registro.php">
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">

            <div class="campo">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" placeholder="Tu nombre"
                       value="<?= htmlspecialchars($nombre) ?>" required>
            </div>

            <div class="campo">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="tucorreo@ejemplo.com"
                       value="<?= htmlspecialchars($email) ?>" required>
            </div>

            <div class="campo">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="Mínimo 6 caracteres" required>
            </div>

            <div class="campo">
                <label for="confirmar">Confirmar contraseña</label>
                <input type="password" id="confirmar" name="confirmar" placeholder="Repite tu contraseña" required>
            </div>

            <p class="aviso" role="alert"><?= htmlspecialchars($mensaje) ?></p>

            <div class="botones">
                <button type="submit" class="btn btn-enviar">Crear cuenta</button>
                <a class="btn btn-cancelar" href="../index.php">Cancelar</a>
            </div>
        </form>

    <?php endif; ?>

    </main>
</body>
</html>