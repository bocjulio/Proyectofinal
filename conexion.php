-- =============================================
-- BASE DE DATOS: Huellitas Felices
-- Guardería Canina
-- =============================================

-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS huellitas_felices;
USE huellitas_felices;

-- =============================================
-- TABLA: duenos
-- Almacena los datos del dueño de la mascota
-- =============================================
CREATE TABLE IF NOT EXISTS duenos (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    telefono    VARCHAR(20),
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- TABLA: mascotas
-- Almacena los datos de la mascota
-- =============================================
CREATE TABLE IF NOT EXISTS mascotas (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    id_dueno    INT NOT NULL,
    nombre_perro VARCHAR(100) NOT NULL,
    raza        VARCHAR(100),
    edad        INT,
    tamanio     ENUM('pequeño', 'mediano', 'grande'),
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_dueno) REFERENCES duenos(id) ON DELETE CASCADE
);
