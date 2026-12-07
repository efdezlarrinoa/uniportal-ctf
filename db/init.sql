CREATE DATABASE IF NOT EXISTS uniportal_db;
USE uniportal_db;

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL
);

CREATE TABLE departamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100)
);

CREATE TABLE profesores (
    id INT AUTO_INCREMENT PRIMARY KEY, 
    uuid VARCHAR(36) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE, 
    password VARCHAR(255), 
    nombre VARCHAR(100),
    rol_id INT,
    departamento_id INT,
    FOREIGN KEY (rol_id) REFERENCES roles(id),
    FOREIGN KEY (departamento_id) REFERENCES departamentos(id)
);

CREATE TABLE alumnos (
    id INT AUTO_INCREMENT PRIMARY KEY, 
    uuid VARCHAR(36) UNIQUE NOT NULL,
    expediente VARCHAR(20) UNIQUE,
    nombre VARCHAR(100), 
    email VARCHAR(100),
    password VARCHAR(255),
    fecha_matricula DATE
);

CREATE TABLE asignaturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) UNIQUE,
    nombre VARCHAR(100),
    creditos INT
);

CREATE TABLE calificaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alumno_id INT,
    asignatura_id INT,
    nota DECIMAL(4,2),
    convocatoria VARCHAR(50),
    FOREIGN KEY (alumno_id) REFERENCES alumnos(id),
    FOREIGN KEY (asignatura_id) REFERENCES asignaturas(id)
);

INSERT INTO roles (nombre_rol) VALUES ('Administrador'), ('Docente'), ('Gestor');
INSERT INTO departamentos (nombre) VALUES ('Ingeniería Informática'), ('Matemáticas Aplicadas'), ('Ciberseguridad');

-- Profesor activo (objetivo de la inyección SQL)
INSERT INTO profesores (uuid, email, password, nombre, rol_id, departamento_id) 
VALUES (UUID(), 'agomez@uniportal.local', 'PwoassrdSuperSegura123!', 'Dr. Arturo Gómez', 1, 3);

-- Ex-profesor (el que el alumno suplantará con el JWT)
INSERT INTO profesores (uuid, email, password, nombre, rol_id, departamento_id) 
VALUES ('550e8400-e29b-41d4-a716-446655440000', 'exprofesor@uniportal.local', 'desactivado', 'Hector Vargas', 2, 1);

INSERT INTO alumnos (uuid, expediente, nombre, email, password, fecha_matricula) VALUES 
(UUID(), 'EXP-2023-001', 'Enrique Pastor', 'epastor@alumnos.uniportal.local', 'Alumno123!', '2023-09-01'),
(UUID(), 'EXP-2023-002', 'María Garcés', 'mgarces@alumnos.uniportal.local', 'Alumno123!', '2023-09-01'),
(UUID(), 'EXP-2023-003', 'Javier López', 'jlopez@alumnos.uniportal.local', 'Alumno123!', '2023-09-01');

INSERT INTO asignaturas (codigo, nombre, creditos) VALUES 
('INF-101', 'Sistemas Microinformáticos y Redes', 6),
('DAW-202', 'Despliegue de Aplicaciones Web', 6),
('SEG-303', 'Seguridad Informática y Criptografía', 9);

INSERT INTO calificaciones (alumno_id, asignatura_id, nota, convocatoria) VALUES 
(1, 1, 3.50, 'Ordinaria'),
(2, 2, 8.75, 'Ordinaria'),
(3, 3, 6.00, 'Ordinaria'),
(1, 3, 4.20, 'Ordinaria');