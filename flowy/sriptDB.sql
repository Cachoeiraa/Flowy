-- 1. Cria o banco e seleciona
CREATE DATABASE IF NOT EXISTS flowy
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE flowy;

-- 2. Tabela de usuarios
DROP TABLE IF EXISTS usuarios;
CREATE TABLE usuarios (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  cpf VARCHAR(11) NOT NULL,
  data_nasc DATE NOT NULL,
  telefone VARCHAR(20),
  email VARCHAR(100) NOT NULL,
  UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- 3. Tabela de admins
DROP TABLE IF EXISTS admins;
CREATE TABLE admins (
  id_admin INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  UNIQUE KEY uq_admins_username (username)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
