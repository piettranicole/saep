CREATE DATABASE IF NOT EXISTS clinica_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clinica_db;

CREATE TABLE usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE paciente (
    id_paciente INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    data_nasc DATE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE medico (
    id_medico INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    crm VARCHAR(20) NOT NULL UNIQUE,
    especialidade VARCHAR(60) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE consulta (
    id_consulta INT AUTO_INCREMENT PRIMARY KEY,
    id_paciente INT NOT NULL,
    id_medico INT NOT NULL,
    data_hora DATETIME NOT NULL,
    motivo VARCHAR(150) NOT NULL,
    FOREIGN KEY (id_paciente) REFERENCES paciente (id_paciente),
    FOREIGN KEY (id_medico) REFERENCES medico (id_medico),
    UNIQUE (id_medico, data_hora)
) ENGINE=InnoDB;


INSERT INTO usuario (nome, email, senha) VALUES
('Ana Souza', 'ana@clinica.com', ''),
('Bruno Lima', 'bruno@clinica.com', ''),
('Carla Alves', 'carla@clinica.com', '');

INSERT INTO paciente (nome, telefone, data_nasc) VALUES
('João Rocha', '11911110001', '1998-05-10'),
('Maria Silva', '11911110002', '1985-03-22'),
('Pedro Costa', '11911110003', '2001-09-15');

INSERT INTO medico (nome, crm, especialidade) VALUES
('Mariana Reis', 'SP-10001', 'Clínica Geral'),
('Rafael Dias', 'SP-10002', 'Cardiologia'),
('Paula Gomes', 'SP-10003', 'Dermatologia');
