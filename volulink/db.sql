-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS VolunLink;
USE VolunLink;
-- Tabla de estudiantes (CRUD)
CREATE TABLE IF NOT EXISTS estudiantes (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(100) NOT NULL,
 correo VARCHAR(100) NOT NULL UNIQUE,
 fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Tabla de usuarios (Login)
CREATE TABLE IF NOT EXISTS usuarios (
 id INT AUTO_INCREMENT PRIMARY KEY,
 usuario VARCHAR(50) NOT NULL UNIQUE,
 clave VARCHAR(255) NOT NULL,
 fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Insertar usuario admin (contraseña: admin123)
INSERT INTO usuarios (usuario, clave) VALUES ('admin', 'admin123');