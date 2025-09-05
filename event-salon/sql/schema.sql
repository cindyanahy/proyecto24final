
-- =========================
-- Sistema de gestión para un salón de eventos
-- Esquema MySQL (compatible con phpMyAdmin)
-- =========================
-- NOTA: Se incluye una tabla 'usuarios' para autenticación de Administrador/Empleado/Cliente.
-- La tabla 'clientes' se mantiene para datos de clientes y puede vincularse a usuarios (opcional).

CREATE DATABASE IF NOT EXISTS salon_eventos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE salon_eventos;

-- Roles
DROP TABLE IF EXISTS roles;
CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(20) NOT NULL
);

INSERT INTO roles (nombre) VALUES ('Administrador'), ('Empleado'), ('Cliente');

-- Eventos
DROP TABLE IF EXISTS eventos;
CREATE TABLE eventos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  fecha DATE NOT NULL,
  hora TIME NOT NULL,
  capacidad INT NOT NULL,
  precio FLOAT NOT NULL
);

-- Clientes (catálogo de clientes)
DROP TABLE IF EXISTS clientes;
CREATE TABLE clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  correo VARCHAR(100) UNIQUE NOT NULL,
  contraseña VARCHAR(255) NOT NULL,
  teléfono VARCHAR(15) NOT NULL
);

-- Proveedores
DROP TABLE IF EXISTS proveedores;
CREATE TABLE proveedores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  correo VARCHAR(100) UNIQUE NOT NULL,
  teléfono VARCHAR(15) NOT NULL,
  tipo VARCHAR(20) NOT NULL
);

-- Finanzas
DROP TABLE IF EXISTS finanzas;
CREATE TABLE finanzas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fecha DATE NOT NULL,
  ingresos FLOAT NOT NULL,
  gastos FLOAT NOT NULL,
  balance FLOAT NOT NULL
);

-- Usuarios para login (separado de 'clientes' por flexibilidad)
DROP TABLE IF EXISTS usuarios;
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  correo VARCHAR(100) UNIQUE NOT NULL,
  contraseña VARCHAR(255) NOT NULL,
  role_id INT NOT NULL,
  cliente_id INT DEFAULT NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id),
  FOREIGN KEY (cliente_id) REFERENCES clientes(id)
);

-- Usuario administrador por defecto: admin@salon.com / Admin123*
-- La contraseña se actualizará manualmente si no se usa el seeder PHP.
INSERT INTO usuarios (nombre, correo, contraseña, role_id)
VALUES ('Administrador', 'admin@salon.com', '$2y$10$Rui8sJce6Uou7JzCjvHulO7C4C0H7m8R6c5mVY0bR9G0T8j5eV5bW', 1);
-- (El hash anterior NO es válido; se recomienda ejecutar el seeder PHP para generar un hash real).
