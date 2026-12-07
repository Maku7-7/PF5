CREATE DATABASE IF NOT EXISTS CRUD 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;
USE CRUD;

-- el utf8mb lo añadí para que acepte la Ñ sin que la cambie por otra cosa nadaqueverienta

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'usuario') NOT NULL DEFAULT 'usuario'
) ENGINE=InnoDB;

CREATE TABLE aplicaciones (
    id_app INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    desarrollador VARCHAR(100) NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE respuestas_encuesta (
    id_respuesta INT AUTO_INCREMENT PRIMARY KEY,
    id_app INT NOT NULL,
    edad INT NOT NULL,
    frecuencia_uso ENUM('Diario', 'Semanal', 'Mensual', 'Rara vez') NOT NULL,
    horas_promedio DECIMAL(4,2) NOT NULL,
    calificacion TINYINT NOT NULL CHECK (calificacion BETWEEN 1 AND 5),
    comentarios TEXT NULL,
    fecha_respuesta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_app_encuesta 
        FOREIGN KEY (id_app) REFERENCES aplicaciones(id_app) 
        ON DELETE CASCADE 
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- en la parte de la llave foranea se añadio el "on delete" para que tambien se borre la encuesta
-- al borrar una aplicacion

