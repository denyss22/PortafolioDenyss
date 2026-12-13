<?php
// =====================================================
// admin.php  →  PANEL DEL ADMINISTRADOR
// Lista de usuarios: agregar, dar de baja / reactivar, editar y eliminar.
// Con paginación (4 usuarios por página).
// =====================================================
session_start();
require 'conexion.php';

// Token contra ataques CSRF
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// ---------- Solo entra un administrador con la cuenta activa ----------
if (!isset($_SESSION['usuario'])) {
    header('Location: formularios.php');
    exit;
}

$st = $pdo->prepare('SELECT id_rol, estado FROM usuarios WHERE id = ?');
$st->execute([$_SESSION['usuario']['id']]);
$yo = $st->fetch();

if (!$yo || (int)$yo['estado'] !== 1) {
    unset($_SESSION['usuario']);
    header('Location: formularios.php?aviso=baja');
    exit;
}
if ((int)$yo['id_rol'] !== 1) {
    header('Location: ../index.php');   // no es administrador
    exit;
}

$miId  = (int)$_SESSION['usuario']['id'];
$error = '';

// ---------- Paginación: página actual (viene por GET o por POST) ----------
$porPagina = 4;
$pagina    = max(1, (int)($_POST['pagina'] ?? $_GET['pagina'] ?? 1));
$volver    = 'admin.php?pagina=' . $pagina;   // a dónde regresar después de una acción

// Datos del formulario "nuevo usuario" (para no perderlos si hay un error)
$nuevo = ['nombre' => '', 'email' => '', 'id_rol' => 2];

// ---------- Acciones ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id  = (int)($_POST['id'] ?? 0);
    $acc = $_POST['accion'] ?? '';

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $error = 'El formulario expiró. Recarga la página.';

    } elseif ($acc === 'estado' && $id > 0 && $id !== $miId) {
        // Dar de baja / reactivar
        $pdo->prepare('UPDATE usuarios SET estado = 1 - estado WHERE id = ?')->execute([$id]);
        header('Location: ' . $volver);
        exit;

    } elseif ($acc === 'eliminar' && $id > 0 && $id !== $miId) {
        $pdo->prepare('DELETE FROM usuarios WHERE id = ?')->execute([$id]);
        header('Location: ' . $volver);
        exit;

    } elseif ($acc === 'crear') {
        // Agregar un usuario nuevo
        $n = trim($_POST['nombre'] ?? '');
        $e = strtolower(trim($_POST['email'] ?? ''));
        $r = ((int)($_POST['id_rol'] ?? 2) === 1) ? 1 : 2;
        $p = $_POST['password'] ?? '';
        $nuevo = ['nombre' => $n, 'email' => $e, 'id_rol' => $r];

        if ($n === '') {
            $error = 'Escribe el nombre.';
        } elseif (!filter_var($e, FILTER_VALIDATE_EMAIL)) {
            $error = 'El email no es válido.';
        } elseif (strlen($p) < 6) {
            $error = 'La contraseña debe tener al menos 6 caracteres.';
        } else {
            $st = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
            $st->execute([$e]);
            if ($st->fetch()) {
                $error = 'Ese email ya está en uso.';
            } else {
                $pdo->prepare('INSERT INTO usuarios (nombre, email, password, id_rol, estado) VALUES (?, ?, ?, ?, 1)')
                    ->execute([$n, $e, password_hash($p, PASSWORD_DEFAULT), $r]);

                // Ir a la última página para ver al usuario recién agregado
                $total   = (int)$pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
                $ultima  = max(1, (int)ceil($total / $porPagina));
                header('Location: admin.php?pagina=' . $ultima);
                exit;
            }
        }
        $_GET['nuevo'] = 1;   // si hubo error, se vuelve a mostrar el formulario

    } elseif ($acc === 'guardar' && $id > 0) {
        $n = trim($_POST['nombre'] ?? '');
        $e = strtolower(trim($_POST['email'] ?? ''));
        $r = ((int)($_POST['id_rol'] ?? 2) === 1) ? 1 : 2;
        $p = $_POST['password'] ?? '';
        if ($id === $miId) { $r = 1; }   // el admin no se quita su propio rol

        if ($n === '') {
            $error = 'Escribe el nombre.';
        } elseif (!filter_var($e, FILTER_VALIDATE_EMAIL)) {
            $error = 'El email no es válido.';
        } elseif ($p !== '' && strlen($p) < 6) {
            $error = 'La contraseña debe tener al menos 6 caracteres.';
        } else {
            $st = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? AND id <> ?');
            $st->execute([$e, $id]);
            if ($st->fetch()) {
                $error = 'Ese email ya está en uso.';
            } else {
                if ($p !== '') {
                    $pdo->prepare('UPDATE usuarios SET nombre = ?, email = ?, id_rol = ?, password = ? WHERE id = ?')
                        ->execute([$n, $e, $r, password_hash($p, PASSWORD_DEFAULT), $id]);
                } else {
                    $pdo->prepare('UPDATE usuarios SET nombre = ?, email = ?, id_rol = ? WHERE id = ?')
                        ->execute([$n, $e, $r, $id]);
                }
                header('Location: ' . $volver);
                exit;
            }
        }
        $_GET['editar'] = $id;   // si hubo error, se vuelve a mostrar el formulario
    }
}

// ---------- Datos para mostrar ----------
$editando = null;
if (isset($_GET['editar'])) {
    $st = $pdo->prepare('SELECT id, nombre, email, id_rol FROM usuarios WHERE id = ?');
    $st->execute([(int)$_GET['editar']]);
    $editando = $st->fetch() ?: null;
}

// El formulario de "nuevo" solo se muestra si no se está editando a alguien
$mostrarNuevo = isset($_GET['nuevo']) && !$editando;

// Total de usuarios y páginas (se calcula después de las acciones)
$total        = (int)$pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
$totalPaginas = max(1, (int)ceil($total / $porPagina));
if ($pagina > $totalPaginas) { $pagina = $totalPaginas; }   // por si la página ya no existe
$offset = ($pagina - 1) * $porPagina;

// Los números son enteros ya validados, por eso se pueden poner directo en el SQL
$lista = $pdo->query(
    'SELECT id, nombre, email, password, id_rol, estado FROM usuarios ORDER BY id LIMIT '
    . (int)$porPagina . ' OFFSET ' . (int)$offset
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de usuarios | Portafolio</title>
    <link rel="stylesheet" href="estilo-sesion.css">
    <style>
        /* Solo para esta página (no se toca estilo-sesion.css) */
        body{ align-items: flex-start; }
        .caja{ width: min(100%, 1100px); }
        .tabla-scroll{ overflow-x: auto; }
        .tabla-usuarios{ width: 100%; border-collapse: separate; border-spacing: 6px; text-align: center; }
        .tabla-usuarios th{
            padding: 0.7rem 0.6rem; font-size: 0.85rem; color: #fff; white-space: nowrap;
            background: linear-gradient(120deg, var(--morado), var(--rosa)); border-radius: 12px;
        }
        .tabla-usuarios td{ padding: 0.55rem 0.6rem; font-size: 0.9rem; color: var(--tinta); background: #faf5ff; border-radius: 10px; }
        .tabla-usuarios tr.baja td{ background: #fde8ee; color: #8a3552; }
        .tabla-usuarios form{ margin: 0; }
        .tabla-usuarios .pass{ font-family: monospace; color: rgb(100, 85, 120); }
        .btn-mini{
            display: inline-block; padding: 0.4rem 0.9rem; font-family: inherit; font-size: 0.8rem; font-weight: 600;
            text-decoration: none; color: #fff; border: none; border-radius: 50px; cursor: pointer; background: var(--tinta);
        }
        .btn-mini.rojo{ background: #c0392b; }

        /* ---------- Barra superior con el botón de agregar ---------- */
        .barra-acciones{ display: flex; justify-content: flex-end; margin-bottom: 0.6rem; }
        .btn-agregar{
            display: inline-block; padding: 0.6rem 1.3rem; font-family: inherit; font-size: 0.9rem; font-weight: 700;
            text-decoration: none; color: #fff; border: none; border-radius: 50px; cursor: pointer;
            background: #2e9e4f; transition: background-color 0.2s;
        }
        .btn-agregar:hover{ background: #258340; }

        /* ---------- Switch de estado ---------- */
        .estado-celda{ display: inline-flex; align-items: center; gap: 0.5rem; }
        .estado-texto{ min-width: 42px; font-size: 0.8rem; font-weight: 700; text-align: left; }
        .estado-texto.on{ color: #2e9e4f; }
        .estado-texto.off{ color: #c0392b; }

        .switch{
            position: relative; display: inline-block; width: 52px; height: 28px; padding: 0;
            border: none; border-radius: 50px; cursor: pointer;
            transition: background-color 0.2s;
        }
        .switch::after{
            content: ''; position: absolute; top: 3px; left: 3px; width: 22px; height: 22px;
            border-radius: 50%; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.3);
            transition: transform 0.2s;
        }
        /* Inactivo = rojo */
        .switch.off{ background: #c0392b !important; }
        /* Activo = verde */
        .switch.on{ background: #2e9e4f !important; }
        .switch.on::after{ transform: translateX(24px); }
        .switch:focus-visible{ outline: 3px solid rgba(138, 43, 226, 0.5); outline-offset: 2px; }
        span.switch{ cursor: not-allowed; }

        /* ---------- Paginación ---------- */
        .paginacion{ display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 0.4rem; margin-top: 1.2rem; }
        .pag-btn{
            display: inline-block; min-width: 38px; padding: 0.5rem 0.9rem; font-size: 0.85rem; font-weight: 600;
            text-align: center; text-decoration: none; color: var(--tinta); background: #f3ebfa;
            border-radius: 50px; transition: background-color 0.2s, color 0.2s;
        }
        a.pag-btn:hover{ background: #e4d3f5; }
        .pag-btn.actual{ color: #fff; background: linear-gradient(120deg, var(--morado), var(--rosa)); }
        .pag-btn.deshabilitado{ opacity: 0.4; cursor: not-allowed; }
        .pag-info{ margin-top: 0.6rem; font-size: 0.8rem; text-align: center; color: rgb(100, 85, 120); }

        .form-editar{ max-width: 440px; margin: 0 auto 1.6rem; padding: 1.2rem; background: #f3ebfa; border-radius: 18px; }
        .form-editar h2{ margin: 0 0 0.8rem; font-size: 1.1rem; text-align: center; color: var(--tinta); }
        .form-editar select{ width: 100%; padding: 0.75rem 1rem; font-family: inherit; font-size: 1rem; color: var(--tinta); background: #faf5ff; border: 1.5px solid rgba(138, 43, 226, 0.25); border-radius: 14px; }
    </style>
</head>
<body>
    <main class="caja">

        <h1>Lista de usuarios</h1>
        <p class="texto">Administrador: <b><?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></b></p>

        <?php if ($error): ?>
            <p class="aviso" role="alert"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if ($mostrarNuevo): ?>
        <!-- ============ Formulario: agregar usuario ============ -->
        <form method="post" action="admin.php" class="form-editar">
            <h2>Agregar usuario</h2>
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
            <input type="hidden" name="accion" value="crear">
            <input type="hidden" name="pagina" value="<?= $pagina ?>">

            <div class="campo">
                <label for="n-nombre">Nombre</label>
                <input type="text" id="n-nombre" name="nombre" value="<?= htmlspecialchars($nuevo['nombre']) ?>" required>
            </div>
            <div class="campo">
                <label for="n-email">Email</label>
                <input type="email" id="n-email" name="email" value="<?= htmlspecialchars($nuevo['email']) ?>" required>
            </div>
            <div class="campo">
                <label for="n-pass">Contraseña</label>
                <input type="password" id="n-pass" name="password" placeholder="Mínimo 6 caracteres" required minlength="6">
            </div>
            <div class="campo">
                <label for="n-rol">Rol</label>
                <select id="n-rol" name="id_rol">
                    <option value="2" <?= (int)$nuevo['id_rol'] === 2 ? 'selected' : '' ?>>2 - Usuario</option>
                    <option value="1" <?= (int)$nuevo['id_rol'] === 1 ? 'selected' : '' ?>>1 - Administrador</option>
                </select>
            </div>
            <div class="botones">
                <button type="submit" class="btn btn-enviar">Agregar</button>
                <a class="btn btn-cancelar" href="admin.php?pagina=<?= $pagina ?>">Cancelar</a>
            </div>
        </form>
        <?php endif; ?>

        <?php if ($editando): ?>
        <!-- ============ Formulario: editar usuario ============ -->
        <form method="post" action="admin.php" class="form-editar">
            <h2>Editar usuario</h2>
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
            <input type="hidden" name="accion" value="guardar">
            <input type="hidden" name="id" value="<?= (int)$editando['id'] ?>">
            <input type="hidden" name="pagina" value="<?= $pagina ?>">

            <div class="campo">
                <label for="e-nombre">Nombre</label>
                <input type="text" id="e-nombre" name="nombre" value="<?= htmlspecialchars($editando['nombre']) ?>" required>
            </div>
            <div class="campo">
                <label for="e-email">Email</label>
                <input type="email" id="e-email" name="email" value="<?= htmlspecialchars($editando['email']) ?>" required>
            </div>
            <div class="campo">
                <label for="e-pass">Nueva contraseña (vacío = no cambiar)</label>
                <input type="password" id="e-pass" name="password" placeholder="Mínimo 6 caracteres">
            </div>
            <div class="campo">
                <label for="e-rol">Rol</label>
                <select id="e-rol" name="id_rol">
                    <option value="2" <?= (int)$editando['id_rol'] === 2 ? 'selected' : '' ?>>2 - Usuario</option>
                    <option value="1" <?= (int)$editando['id_rol'] === 1 ? 'selected' : '' ?>>1 - Administrador</option>
                </select>
            </div>
            <div class="botones">
                <button type="submit" class="btn btn-enviar">Guardar</button>
                <a class="btn btn-cancelar" href="admin.php?pagina=<?= $pagina ?>">Cancelar</a>
            </div>
        </form>
        <?php endif; ?>

        <?php if (!$mostrarNuevo): ?>
        <div class="barra-acciones">
            <a class="btn-agregar" href="admin.php?pagina=<?= $pagina ?>&nuevo=1">+ Agregar usuario</a>
        </div>
        <?php endif; ?>

        <div class="tabla-scroll">
        <table class="tabla-usuarios">
            <thead>
                <tr>
                    <th>ID</th><th>Nombre</th><th>Email</th>
                    <th>id_rol</th><th>Estado</th><th>Editar</th><th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($lista as $fila):
                $activo = (int)$fila['estado'] === 1;
                $soyYo  = (int)$fila['id'] === $miId;
            ?>
                <tr class="<?= $activo ? '' : 'baja' ?>">
                    <td><?= (int)$fila['id'] ?></td>
                    <td><?= htmlspecialchars($fila['nombre']) ?></td>
                    <td><?= htmlspecialchars($fila['email']) ?></td>
                    <td><?= (int)$fila['id_rol'] ?> <small>(<?= (int)$fila['id_rol'] === 1 ? 'Admin' : 'Usuario' ?>)</small></td>
                    <td>
                        <div class="estado-celda">
                        <?php if ($soyYo): ?>
                            <span class="switch on" title="No puedes darte de baja a ti mismo"></span>
                            <span class="estado-texto on">Activo</span>
                        <?php else: ?>
                            <form method="post" action="admin.php">
                                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                                <input type="hidden" name="accion" value="estado">
                                <input type="hidden" name="id" value="<?= (int)$fila['id'] ?>">
                                <input type="hidden" name="pagina" value="<?= $pagina ?>">
                                <button type="submit"
                                    class="switch <?= $activo ? 'on' : 'off' ?>"
                                    role="switch"
                                    aria-checked="<?= $activo ? 'true' : 'false' ?>"
                                    aria-label="Estado de <?= htmlspecialchars($fila['email'], ENT_QUOTES) ?>"
                                    onclick="return confirm('<?= $activo ? '¿Dar de baja' : '¿Reactivar' ?> a <?= htmlspecialchars($fila['email'], ENT_QUOTES) ?>?')">
                                </button>
                            </form>
                            <span class="estado-texto <?= $activo ? 'on' : 'off' ?>"><?= $activo ? 'Activo' : 'Baja' ?></span>
                        <?php endif; ?>
                        </div>
                    </td>
                    <td><a class="btn-mini" href="admin.php?pagina=<?= $pagina ?>&editar=<?= (int)$fila['id'] ?>">Editar</a></td>
                    <td>
                        <?php if (!$soyYo): ?>
                        <form method="post" action="admin.php" onsubmit="return confirm('¿Eliminar definitivamente a este usuario?')">
                            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="id" value="<?= (int)$fila['id'] ?>">
                            <input type="hidden" name="pagina" value="<?= $pagina ?>">
                            <button type="submit" class="btn-mini rojo">Eliminar</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>

        <?php if ($totalPaginas > 1): ?>
        <nav class="paginacion" aria-label="Paginación de usuarios">
            <?php if ($pagina > 1): ?>
                <a class="pag-btn" href="admin.php?pagina=<?= $pagina - 1 ?>">&laquo; Anterior</a>
            <?php else: ?>
                <span class="pag-btn deshabilitado">&laquo; Anterior</span>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                <?php if ($i === $pagina): ?>
                    <span class="pag-btn actual" aria-current="page"><?= $i ?></span>
                <?php else: ?>
                    <a class="pag-btn" href="admin.php?pagina=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($pagina < $totalPaginas): ?>
                <a class="pag-btn" href="admin.php?pagina=<?= $pagina + 1 ?>">Siguiente &raquo;</a>
            <?php else: ?>
                <span class="pag-btn deshabilitado">Siguiente &raquo;</span>
            <?php endif; ?>
        </nav>
        <p class="pag-info">Página <?= $pagina ?> de <?= $totalPaginas ?> · <?= $total ?> usuarios</p>
        <?php endif; ?>

        <div class="botones" style="margin-top: 1.4rem;">
            <a class="btn btn-cancelar" href="../index.php">Volver al portafolio</a>
            <a class="btn btn-enviar" href="destruirsesion.php">Cerrar sesión</a>
        </div>

    </main>
</body>
</html>