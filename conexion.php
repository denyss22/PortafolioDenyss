<?php
// Datos por defecto de Laragon
$host = "sqlXXX.infinityfree.com"; // Tu MySQL Hostname
$db   = "if0_43684549_portafolio"; // Nombre completo de tu BD en InfinityFree
$user = "if0_43684549";            // Tu usuario MySQL
$clave = "TU_CONTRASEÑA_AQUI"; // Tu contraseña de MySQL

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$bd;charset=utf8mb4",
        $usuario,
        $clave,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('No se pudo conectar a la base de datos. Revisa que MySQL esté encendido en Laragon y que hayas importado database.sql.');
}

// // Mensaje de bienvenida: solo se muestra si abres este archivo directamente
// if (basename($_SERVER["SCRIPT_FILENAME"]) === basename (__FILE__)){
//     echo "<h2>¡Bienvenido al servidor!</h2>";
//     echo "<p>Conexión a la base de datos <b>" . htmlspecialchars($bd) . "</b> establecida correctamente.</p>";
// }