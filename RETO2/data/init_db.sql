CREATE DATABASE IF NOT EXISTS reto1;
USE reto1;

CREATE TABLE IF NOT EXISTS cliente (
  documento VARCHAR(8) PRIMARY KEY,
  nombre VARCHAR(255),
  fecha_nacimiento DATE,
  genero VARCHAR(20),
  deuda DECIMAL(18,2) DEFAULT 0,
  otros JSON
);

CREATE TABLE IF NOT EXISTS telefono (
  id INT AUTO_INCREMENT PRIMARY KEY,
  documento VARCHAR(8),
  telefono VARCHAR(30),
  tipo VARCHAR(20),
  fecha_actualizacion DATE
);

CREATE TABLE IF NOT EXISTS correo (
  id INT AUTO_INCREMENT PRIMARY KEY,
  documento VARCHAR(8),
  correo VARCHAR(255)
);
