-- Propuesta simple de modelo de base de datos para usuarios, apps y contratos
-- Asumimos MySQL. Ejecuta esto en phpMyAdmin o MySQL Workbench después de crear una DB llamada 'mini_dashboard'.

-- Crear la base de datos (opcional, si no existe)
CREATE DATABASE IF NOT EXISTS mini_dashboard;
USE mini_dashboard;

-- Tabla Users (Usuarios)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    fecha_registro DATE NOT NULL
);

-- Tabla Apps (Aplicaciones)
CREATE TABLE apps (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    usuario_id INT NOT NULL,
    fecha_creacion DATE NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabla Contracts (Contratos)
CREATE TABLE contracts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    app_id INT NOT NULL,
    tipo VARCHAR(50) NOT NULL,  -- e.g., 'premium', 'basic'
    valor DECIMAL(10,2) NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    FOREIGN KEY (app_id) REFERENCES apps(id) ON DELETE CASCADE
);

-- Datos mock para testing (KPIs: ~5 usuarios, ~3 apps, ~10 contratos)
-- Insertar usuarios
INSERT INTO users (nombre, email, fecha_registro) VALUES
('Juan Pérez', 'juan@example.com', '2023-01-15'),
('María García', 'maria@example.com', '2023-02-20'),
('Carlos López', 'carlos@example.com', '2023-03-10'),
('Ana Martínez', 'ana@example.com', '2023-04-05'),
('Luis Rodríguez', 'luis@example.com', '2023-05-12');

-- Insertar apps (asignadas a usuarios)
INSERT INTO apps (nombre, descripcion, usuario_id, fecha_creacion) VALUES
('App Movil 1', 'Aplicación para gestión de tareas', 1, '2023-01-20'),
('Web Dashboard', 'Panel de control web', 2, '2023-02-25'),
('API Service', 'Servicio de API para integraciones', 3, '2023-03-15');

-- Insertar contratos (asignados a apps)
INSERT INTO contracts (app_id, tipo, valor, fecha_inicio, fecha_fin) VALUES
(3, 'premium', 150.00, '2023-02-01', '2023-07-31'),
(1, 'basic', 50.00, '2023-08-01', '2023-12-31'),
(2, 'premium', 200.00, '2023-03-01', '2023-08-31'),
(2, 'premium', 200.00, '2023-09-01', '2024-02-28'),
(3, 'basic', 75.00, '2023-04-01', '2023-09-30'),
(3, 'premium', 150.00, '2023-10-01', '2024-03-31'),
(1, 'premium', 150.00, '2024-04-01', '2024-09-30'),
(2, 'basic', 50.00, '2024-01-01', '2024-06-30'),
(3, 'basic', 75.00, '2024-04-01', '2024-09-30'),
(1, 'basic', 50.00, '2024-07-01', '2024-12-31');
