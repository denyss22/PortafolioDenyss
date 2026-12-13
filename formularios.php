<?php
// =====================================================
// formularios.php  →  INICIAR SESIÓN
// =====================================================
session_start();
require 'conexion.php';

// Token contra ataques CSRF
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$mensaje = '';
$email   = '';

// ===== ADAPTACIÓN: estado (activo / baja) =====
if (($_GET['aviso'] ?? '') === 'baja') {
    $mensaje = 'Tu cuenta está dada de baja. Contacta al administrador.';
}

// Si ya hay sesión, se revisa en la BD que la cuenta siga activa
if (isset($_SESSION['usuario'])) {
    $st = $pdo->prepare('SELECT estado FROM usuarios WHERE id = ?');
    $st->execute([$_SESSION['usuario']['id']]);
    $yo = $st->fetch();

    if (!$yo || (int)$yo['estado'] !== 1) {
        unset($_SESSION['usuario']);   // la dieron de baja: se cierra su sesión
        $mensaje = 'Tu cuenta está dada de baja. Contacta al administrador.';
    }
}
// ===== fin de la adaptación =====

// Si llegó porque intentó abrir un PDF sin tener sesión
if (($_GET['aviso'] ?? '') === 'pdf') {
    $_SESSION['volver'] = '../index.php#actividades';
    $mensaje = 'Inicia sesión o regístrate para ver y descargar los PDF.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $mensaje = 'El formulario expiró. Recarga la página.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = 'El email no es válido.';
    } elseif ($pass === '') {
        $mensaje = 'Escribe tu contraseña.';
    } else {
        $st = $pdo->prepare('SELECT id, nombre, password, id_rol, estado FROM usuarios WHERE email = ?');
        $st->execute([$email]);
        $u = $st->fetch();

        if ($u && password_verify($pass, $u['password'])) {
            // Cuenta dada de baja: no entra
            if ((int)$u['estado'] !== 1) {
                header('Location: formularios.php?aviso=baja');
                exit;
            }

            session_regenerate_id(true);
            $_SESSION['usuario'] = ['id' => $u['id'], 'nombre' => $u['nombre'], 'id_rol' => (int)$u['id_rol']];

            $destino = $_SESSION['volver'] ?? '../index.php';
            unset($_SESSION['volver']);
            if ((int)$u['id_rol'] === 1) { $destino = 'admin.php'; }   // el admin va a su panel
            header('Location: ' . $destino);
            exit;
        }
        $mensaje = 'Email o contraseña incorrectos.';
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
    <title>Iniciar sesión | Portafolio</title>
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
            <a class="tab" href="registro.php<?= $qs ?>">Regístrame</a>
            <a class="tab activo" href="formularios.php<?= $qs ?>">Iniciar Sesión</a>
        </nav>

        <h1>Bienvenido de nuevo</h1>

        <form method="post" action="formularios.php">
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">

            <div class="campo">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="tucorreo@ejemplo.com"
                       value="<?= htmlspecialchars($email) ?>" required>
            </div>

            <div class="campo">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="Tu contraseña" required>
            </div>

            <p class="aviso" role="alert"><?= htmlspecialchars($mensaje) ?></p>

            <div class="botones">
                <button type="submit" class="btn btn-enviar">Entrar</button>
                <a class="btn btn-cancelar" href="../index.php">Cancelar</a>
            </div>
        </form>

    <?php endif; ?>

    </main>
</body>
</html>