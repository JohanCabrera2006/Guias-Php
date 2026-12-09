CREATE DATABASE IF NOT EXISTS curso_php_mvc_guias_13_15
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE curso_php_mvc_guias_13_15;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'usuario') NOT NULL DEFAULT 'usuario',
    activo TINYINT(1) NOT NULL DEFAULT 1,
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_email (email),
    KEY idx_usuarios_activo (activo)
) ENGINE=InnoDB;

-- Registros de ejemplo para probar el listado. No se insertan contraseñas
-- porque el proyecto de estas tres guías se concentra en READ, UPDATE,
-- borrado lógico y refactorización. Si luego agregas login, usa password_hash().
INSERT INTO usuarios (nombre, email, password, rol, activo)
VALUES
('Ana Gómez', 'ana@example.com', '', 'usuario', 1),
('Carlos Pérez', 'carlos@example.com', '', 'admin', 1),
('Usuario de prueba XSS', 'xss@example.com', '', 'usuario', 1)
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);
