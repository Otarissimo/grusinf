CREATE DATABASE IF NOT EXISTS poc_db;
USE poc_db;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(100) NOT NULL,
    perfil ENUM('admin', 'usuario') DEFAULT 'usuario',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    estoque INT DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Usuários de teste (senhas em texto puro propositalmente para a POC)
INSERT INTO usuarios (nome, email, senha, perfil) VALUES
('Administrador', 'admin@empresa.com', 'admin123', 'admin'),
('João Silva', 'joao@empresa.com', 'joao456', 'usuario'),
('Maria Souza', 'maria@empresa.com', 'maria789', 'usuario'),
('Carlos Lima', 'carlos@empresa.com', 'carlos321', 'usuario');

-- Dados sensíveis de exemplo
INSERT INTO produtos (nome, descricao, preco, estoque) VALUES
('Notebook Dell', 'Notebook i7 16GB RAM', 4500.00, 10),
('Mouse Logitech', 'Mouse sem fio ergonômico', 150.00, 50),
('Teclado Mecânico', 'Teclado RGB Switch Blue', 350.00, 30),
('Monitor 27"', 'Monitor Full HD IPS', 1200.00, 15);
