-- =========================================================
-- SIBIO - Sistema de Gestion de Prestamos de Libros
-- Script de creacion de base de datos + datos de prueba
-- Universidad Agraria del Ecuador - Programacion 4
-- =========================================================

CREATE DATABASE IF NOT EXISTS biblioteca
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE biblioteca;

-- ---------------------------------------------------------
-- Tabla: usuarios (bibliotecarios que administran el sistema)
-- ---------------------------------------------------------
CREATE TABLE usuarios (
    idUsuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fechaRegistro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabla: libros
-- ---------------------------------------------------------
CREATE TABLE libros (
    idLibro INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(120) NOT NULL,
    anioPublicacion INT NOT NULL,
    stock INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabla: prestamos (relacionada con libros y usuarios)
-- ---------------------------------------------------------
CREATE TABLE prestamos (
    idPrestamo INT AUTO_INCREMENT PRIMARY KEY,
    idLibro INT NOT NULL,
    idUsuario INT NOT NULL,
    nombrePrestatario VARCHAR(150) NOT NULL,
    fechaPrestamo DATE NOT NULL,
    fechaDevolucion DATE NULL,
    estado ENUM('prestado','devuelto') NOT NULL DEFAULT 'prestado',
    CONSTRAINT fk_prestamo_libro
        FOREIGN KEY (idLibro) REFERENCES libros(idLibro)
        ON DELETE CASCADE,
    CONSTRAINT fk_prestamo_usuario
        FOREIGN KEY (idUsuario) REFERENCES usuarios(idUsuario)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Datos de prueba
-- ---------------------------------------------------------

-- Usuario de prueba: correo admin@biblioteca.com / clave: Admin123
-- (hash generado con password_hash, ver nota en README)
INSERT INTO usuarios (nombre, email, password) VALUES
('Administrador General', 'admin@biblioteca.com', '$2b$10$P2C1Nhmv5dBL5dQtnyBvP.ERtvwxuuhJXjlkIfqsKDFR1Mt39p3ye');

INSERT INTO libros (titulo, autor, anioPublicacion, stock) VALUES
('Cien Anios de Soledad', 'Gabriel Garcia Marquez', 1967, 5),
('Don Quijote de la Mancha', 'Miguel de Cervantes', 1605, 3),
('El Principito', 'Antoine de Saint-Exupery', 1943, 4),
('1984', 'George Orwell', 1949, 2);

INSERT INTO prestamos (idLibro, idUsuario, nombrePrestatario, fechaPrestamo, fechaDevolucion, estado) VALUES
(1, 1, 'Carlos Zambrano', '2026-07-01', NULL, 'prestado'),
(3, 1, 'Maria Fernandez', '2026-06-20', '2026-07-02', 'devuelto');
