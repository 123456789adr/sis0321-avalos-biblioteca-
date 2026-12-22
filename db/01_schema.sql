-- 01_schema.sql - BiblioHoy (MySQL 8+)
-- Patron Saldo-Umbral-Alerta (SUA). Saldo derivado: NO se almacena disponibilidad.

CREATE DATABASE IF NOT EXISTS bibliohoy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bibliohoy;

DROP VIEW IF EXISTS v_resumen;
DROP VIEW IF EXISTS v_alertas;
DROP VIEW IF EXISTS v_disponibilidad;
DROP TABLE IF EXISTS prestamos;
DROP TABLE IF EXISTS solicituds;
DROP TABLE IF EXISTS movimientos;
DROP TABLE IF EXISTS libros;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(30) NOT NULL DEFAULT 'estudiante', -- estudiante|bibliotecario|direccion
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

-- Maestro (SUA): Libro
CREATE TABLE libros (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(255) NOT NULL,
  autor VARCHAR(255) NOT NULL,
  isbn VARCHAR(50) NULL UNIQUE,
  minimo_disponible INT UNSIGNED NULL, -- RN-05: NULL => sin alerta
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT chk_minimo_no_neg CHECK (minimo_disponible IS NULL OR minimo_disponible >= 0)
);

-- Evento (SUA): Movimiento (INGRESO suma, SALIDA resta)
CREATE TABLE movimientos (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  libro_id BIGINT UNSIGNED NOT NULL,
  tipo ENUM('INGRESO','SALIDA') NOT NULL,
  cantidad INT UNSIGNED NOT NULL, -- RN-03: > 0
  fecha DATE NOT NULL,             -- RN-03: fecha valida
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_mov_libro FOREIGN KEY (libro_id) REFERENCES libros(id) ON DELETE CASCADE,
  CONSTRAINT chk_cantidad_pos CHECK (cantidad > 0),
  INDEX idx_mov_libro_tipo (libro_id, tipo)
);

-- (Extension operativa) solicitudes / prestamos: no forman parte del calculo SUA
CREATE TABLE solicituds (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  libro_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  cantidad INT UNSIGNED NOT NULL,
  estado ENUM('PENDIENTE','ATENDIDA','RECHAZADA') NOT NULL DEFAULT 'PENDIENTE',
  nota VARCHAR(255) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_sol_libro FOREIGN KEY (libro_id) REFERENCES libros(id) ON DELETE CASCADE,
  CONSTRAINT fk_sol_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE prestamos (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  libro_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  solicitud_id BIGINT UNSIGNED NULL,
  cantidad INT UNSIGNED NOT NULL DEFAULT 1,
  fecha_prestamo DATE NOT NULL,
  fecha_limite DATE NOT NULL,
  dias_tolerancia INT UNSIGNED NOT NULL DEFAULT 2,
  fecha_devolucion DATE NULL,
  tarifa_mora_por_dia DECIMAL(8,2) NOT NULL DEFAULT 1.00,
  mora_pagada DECIMAL(8,2) NOT NULL DEFAULT 0.00,
  nota VARCHAR(255) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_pre_libro FOREIGN KEY (libro_id) REFERENCES libros(id) ON DELETE CASCADE,
  CONSTRAINT fk_pre_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_pre_sol FOREIGN KEY (solicitud_id) REFERENCES solicituds(id) ON DELETE SET NULL
);
