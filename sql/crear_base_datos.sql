-- Script para crear la base de datos y tabla de accesos
-- Ejecutar en phpMyAdmin o desde la línea de comandos de MySQL
-- Crear base de datos si no existe
CREATE DATABASE IF NOT EXISTS seguridadaccesos;

-- Usar la base de datos
USE seguridadaccesos;

-- Crear tabla accesos si no existe
CREATE TABLE IF NOT EXISTS accesos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Insertar usuarios de prueba
-- Usar INSERT IGNORE para evitar errores si los usuarios ya existen
INSERT
    IGNORE INTO accesos (usuario, clave)
VALUES
    ('admin', 'admin123'),
    ('usuario', 'password123'),
    ('test', 'test123'),
    ('demo', 'demo123');

-- Verificar usuarios insertados
SELECT
    *
FROM
    accesos;