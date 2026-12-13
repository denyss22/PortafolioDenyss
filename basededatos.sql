-- =====================================================================
--  BASE DE DATOS DEL PORTAFOLIO  (login, roles y control de usuarios)
--
--  CÓMO USARLA:
--   1) Abre phpMyAdmin  →  pestaña "Importar"  →  elige este archivo  →  Continuar.
--      (o pega todo el contenido en la pestaña "SQL" y pulsa Continuar)
--   2) Listo. Se crea la base "portafolio" con todo lo necesario.
--
--  CUENTA DE ADMINISTRADOR INICIAL:
--      Email:       admin@portafolio.com
--      Contraseña:  Admin123
--  >>> Cámbiala al entrar (panel de administrador → Editar). <<<
--
--  Se puede importar más de una vez sin romper nada ni duplicar datos.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS portafolio
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE portafolio;

-- ---------------------------------------------------------------------
--  Tabla de usuarios
--    id_rol : 1 = Administrador, 2 = Usuario estándar
--    estado : 1 = Activo,        0 = Inactivo (no puede iniciar sesión
--                                ni volver a registrarse con ese email)
--    password: SIEMPRE cifrada con bcrypt (empieza con $2y$), nunca en texto plano
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS usuarios (
    id        INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre    VARCHAR(100) NOT NULL,
    email     VARCHAR(150) NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL,
    id_rol    TINYINT      NOT NULL DEFAULT 2,
    estado    TINYINT(1)   NOT NULL DEFAULT 1,
    creado    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_usuarios_rol    CHECK (id_rol IN (1, 2)),
    CONSTRAINT chk_usuarios_estado CHECK (estado IN (0, 1))
) ENGINE=InnoDB;

