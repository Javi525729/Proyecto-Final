-- ─────────────────────────────────────────────────────────────
-- Base de datos: unieventos
-- Importar este archivo en phpMyAdmin (pestaña "Importar")
-- o desde consola: mysql -u root -p < unieventos.sql
-- ─────────────────────────────────────────────────────────────

CREATE DATABASE IF NOT EXISTS unieventos CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE unieventos;

-- ── Tabla de usuarios (login) ───────────────────────────────────
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(20) NOT NULL DEFAULT 'estudiante'
);

INSERT INTO usuarios (nombre, correo, password, rol) VALUES
('Javier Rodriguez', 'estudiante@ug.edu.ec', 'estudiante123', 'estudiante'),
('Administrador UG', 'admin@ug.edu.ec', 'admin123', 'admin');

-- ── Tabla de eventos (entidad CRUD) ─────────────────────────────
CREATE TABLE IF NOT EXISTS eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    categoria VARCHAR(20) NOT NULL,      -- academico | cultural | deportivo
    estado VARCHAR(20) NOT NULL,         -- activo | pendiente | finalizado | cancelado
    fecha DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NULL,
    lugar VARCHAR(150) NOT NULL,
    direccion VARCHAR(200),
    cupo INT NOT NULL DEFAULT 0,
    inscritos INT NOT NULL DEFAULT 0,
    costo VARCHAR(50) DEFAULT 'Gratuito',
    organizador VARCHAR(150),
    telefono VARCHAR(30),
    email_contacto VARCHAR(100),
    requisitos TEXT
);

INSERT INTO eventos
(nombre, descripcion, categoria, estado, fecha, hora_inicio, hora_fin, lugar, direccion, cupo, inscritos, costo, organizador, telefono, email_contacto, requisitos)
VALUES
('Congreso de Ingeniería de Software 2026',
 'Espacio académico para compartir investigaciones, proyectos y avances en el campo del desarrollo de software.',
 'academico', 'activo', '2026-05-28', '09:00:00', '17:00:00', 'Auditorio Principal', 'Edificio Central, planta baja',
 120, 85, 'Gratuito', 'Facultad de Ingeniería', '+593 99 123 4567', 'congreso.software@ug.edu.ec',
 'Estar matriculado en la universidad. Traer identificación estudiantil.'),

('Festival Cultural Universitario',
 'Celebración anual de la diversidad cultural universitaria con presentaciones artísticas y música en vivo.',
 'cultural', 'activo', '2026-06-02', '15:00:00', '22:00:00', 'Plaza Central', 'Plaza principal del campus',
 500, 200, 'Gratuito', 'Dirección de Bienestar', '+593 99 234 5678', 'festival@ug.edu.ec',
 'Abierto a toda la comunidad universitaria.'),

('Torneo Intercarreras de Fútbol',
 'Competencia deportiva entre equipos representativos de cada carrera universitaria.',
 'deportivo', 'pendiente', '2026-06-07', '08:00:00', '18:00:00', 'Cancha Deportiva', 'Complejo deportivo universitario',
 100, 32, 'Gratuito', 'Depto. de Educación Física', '+593 99 345 6789', 'deportes@ug.edu.ec',
 'Inscribirse por equipo (mínimo 7 jugadores).'),

('Seminario de Inteligencia Artificial',
 'Seminario sobre aplicaciones actuales de la IA en distintas industrias, con casos de estudio.',
 'academico', 'activo', '2026-06-14', '10:00:00', '13:00:00', 'Laboratorio de Sistemas', 'Edificio de Informática, piso 2',
 60, 45, 'Gratuito', 'Carrera de Ingeniería de Sistemas', '+593 99 456 7890', 'sistemas@ug.edu.ec',
 'Conocimientos básicos de programación recomendados.'),

('Exposición de Arte Contemporáneo',
 'Muestra de obras de estudiantes y docentes del área de artes, con temática de identidad cultural.',
 'cultural', 'pendiente', '2026-06-20', '09:00:00', '18:00:00', 'Galería de Arte', 'Edificio de Humanidades, planta baja',
 200, 12, 'Gratuito', 'Facultad de Artes', '+593 99 567 8901', 'artes@ug.edu.ec',
 'Abierto al público general.'),

('Maratón Universitaria 5K',
 'Carrera atlética de 5 kilómetros por el campus universitario, con premiación a los tres primeros lugares.',
 'deportivo', 'finalizado', '2026-05-15', '07:00:00', '12:00:00', 'Campus Universitario', 'Salida: entrada principal del campus',
 150, 150, 'Gratuito', 'Depto. de Educación Física', '+593 99 678 9012', 'maraton@ug.edu.ec',
 'Certificado médico vigente. Ropa deportiva y zapatos adecuados.');
