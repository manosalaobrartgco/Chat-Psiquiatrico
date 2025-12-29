/* ============================================================
    BASE DE DATOS COMPLETA PARA EL CHAT PSIQUIÁTRICO
    Autor: Gonzalo Campero Ordoñez
    Sistema de mensajería institucional estilo WhatsApp
    Estructura profesional, limpia y optimizada
   ============================================================ */

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS chat_gregorio_pacheco
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE chat_gregorio_pacheco;
USE chat_psiquiatrico;
-- ===========================================================
--   TABLA: usuarios
-- ===========================================================

DROP TABLE IF EXISTS usuarios;
truncate TABLE usuarios;
select *from usuarios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    servicio_unidad VARCHAR(120) NOT NULL,
    nombre VARCHAR(120) NOT NULL UNIQUE,
    telefono VARCHAR(20) DEFAULT NULL,
    pasword VARCHAR(255) NOT NULL,
    fecha_reg DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Datos de ejemplo
INSERT INTO usuarios (servicio_unidad, nombre, telefono, pasword) VALUES
('Terapia Ocupacional', 'Gonzalo Campero Ordoñez', '65260736', 'gonzalo'),
('Sistemas', 'Gonchi Campero Ordoñez', '70000000', 'gonchi'),
('Arquitectura', 'Appdron Campero Ordoñez', '75000000', 'appdron'),
('Psicología', 'Maria Perez', '79000000', 'maria');


-- ===========================================================
--   TABLA: contactos internos (usuarios registrados)
-- ===========================================================

DROP TABLE IF EXISTS contactos_internos;
truncate TABLE contactos_internos;

CREATE TABLE contactos_internos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_contacto INT NOT NULL,
    fecha_agregado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (id_contacto) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ejemplos
INSERT INTO contactos_internos (id_usuario, id_contacto) VALUES
(1, 2),
(1, 3),
(2, 1),
(3, 1),
(4, 1);


-- ===========================================================
--   TABLA: contactos personales (externos)
-- ===========================================================

DROP TABLE IF EXISTS contactos_personales;
truncate table contactos_personales;

CREATE TABLE contactos_personales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    nombre_contacto VARCHAR(120) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    servicio_unidad VARCHAR(120),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ejemplos
INSERT INTO contactos_personales (id_usuario, nombre_contacto, telefono, servicio_unidad) VALUES
(1, 'Luis Gomez', '60000001', 'Medicina'),
(2, 'Ana Torres', '60000002', 'Enfermería'),
(3, 'Carlos Ramirez', '60000003', 'Odontología');


-- ===========================================================
--   TABLA: mensajes (chat 1 a 1)
-- ===========================================================

DROP TABLE IF EXISTS mensajes;

truncate table mensajes;
CREATE TABLE mensajes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emisor INT NOT NULL,
    receptor INT NOT NULL,
    mensaje TEXT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    leido TINYINT(1) DEFAULT 0,
	tipo VARCHAR(20) NOT NULL DEFAULT 'interno',
	
    FOREIGN KEY (emisor) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (receptor) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

##este se altera la tabla añadiendo leido y luego tipo

ALTER TABLE mensajes ADD leido TINYINT(1) DEFAULT 0;
ALTER TABLE mensajes ADD COLUMN tipo VARCHAR(20) NOT NULL DEFAULT 'interno';


-- Ejemplos
INSERT INTO mensajes (emisor, receptor, mensaje) VALUES
(1, 2, 'Hola Gonchi, ¿cómo estás?'),
(2, 1, 'Hola Gonzalo, todo bien, gracias.'),
(3, 1, 'Hola Gonzalo, soy Appdron.'),
(1, 4, 'Hola Maria, bienvenida al chat');


-- ===========================================================
--   TABLA: img_perfil (fotos en BLOB)
-- ===========================================================

DROP TABLE IF EXISTS img_perfil;
truncate table img_perfil;

CREATE TABLE img_perfil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    nombre VARCHAR(100) DEFAULT NULL,
    tipo VARCHAR(50) DEFAULT NULL,
    contenido LONGBLOB DEFAULT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ejemplos
INSERT INTO img_perfil (id_usuario, nombre, tipo) VALUES
(1, 'Foto de Gonzalo', 'png'),
(3, 'Foto de Appdron', 'png'),
(4, 'Foto de Maria', 'jpg');


-- ===========================================================
--   TABLA: grupos
-- ===========================================================

DROP TABLE IF EXISTS grupos;
truncate table grupos;

CREATE TABLE grupos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    creado_por INT NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (creado_por) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ejemplos
INSERT INTO grupos (nombre, creado_por) VALUES
('Grupo Terapia', 1),
('Grupo Sistemas', 2);


-- ===========================================================
--   TABLA: grupos_miembros
-- ===========================================================

DROP TABLE IF EXISTS grupos_miembros;

CREATE TABLE grupos_miembros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_grupo INT NOT NULL,
    id_usuario INT NOT NULL,

    FOREIGN KEY (id_grupo) REFERENCES grupos(id) ON DELETE CASCADE,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ejemplos
INSERT INTO grupos_miembros (id_grupo, id_usuario) VALUES
(1, 1),
(1, 4),
(2, 2),
(2, 3);


-- ===========================================================
--   TABLA: notificaciones
-- ===========================================================

DROP TABLE IF EXISTS notificaciones;

CREATE TABLE notificaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    titulo VARCHAR(150),
    mensaje TEXT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    leido TINYINT DEFAULT 0,

    FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ejemplos
INSERT INTO notificaciones (id_usuario, titulo, mensaje) VALUES
(1, 'Bienvenida', 'Bienvenido Gonzalo al chat institucional'),
(2, 'Bienvenida', 'Bienvenido Gonchi al chat institucional'),
(3, 'Bienvenida', 'Bienvenido Appdron al chat institucional');


-- ===========================================================
--   CONSULTAS DE VERIFICACIÓN
-- ===========================================================
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS mensajes;
DROP TABLE IF EXISTS contactos_internos;
DROP TABLE IF EXISTS contactos_personales;
DROP TABLE IF EXISTS img_perfil;
DROP TABLE IF EXISTS grupos_miembros;
DROP TABLE IF EXISTS grupos;
DROP TABLE IF EXISTS notificaciones;
DROP TABLE IF EXISTS usuarios;

SET FOREIGN_KEY_CHECKS = 1;

SELECT * FROM usuarios;
SELECT * FROM mensajes;
SELECT * FROM contactos_internos;
SELECT * FROM contactos_personales;
SELECT * FROM img_perfil;
SELECT * FROM grupos;
SELECT * FROM grupos_miembros;
SELECT * FROM notificaciones;



truncate table usuarios;
truncate table mensajes;
truncate table contactos_internos;
truncate table contactos_personales;
truncate table img_perfil;
truncate table grupos;
truncate table grupos_miembros;
truncate table notificaciones;











