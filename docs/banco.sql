-- Criar o banco de dados
CREATE DATABASE IF NOT EXISTS Banco
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE Banco;

-- Criar a tabela cep
CREATE TABLE IF NOT EXISTS cep (
    codigo INT AUTO_INCREMENT PRIMARY KEY,
    logradouro VARCHAR(255) NOT NULL,
    bairro VARCHAR(150) NOT NULL,
    cidade VARCHAR(150) NOT NULL,
    estado CHAR(2) NOT NULL,
    cep VARCHAR(9) NOT NULL
);

-- Inserir alguns registros de exemplo
INSERT INTO cep (logradouro, bairro, cidade, estado, cep) VALUES
('Rua das Flores', 'Centro', 'São Paulo', 'SP', '01001-000'),
('Av. Brasil', 'Copacabana', 'Rio de Janeiro', 'RJ', '22041-001'),
('Rua XV de Novembro', 'Centro', 'Curitiba', 'PR', '80020-310'),
('Av. Afonso Pena', 'Centro', 'Belo Horizonte', 'MG', '30130-003'),
('Rua da Aurora', 'Boa Vista', 'Recife', 'PE', '50050-000');
