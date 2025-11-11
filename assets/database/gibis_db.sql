-- Banco de dados: gibis_db
CREATE DATABASE IF NOT EXISTS gibis_db;
USE gibis_db;

-- Estrutura da tabela: gibis
CREATE TABLE IF NOT EXISTS gibis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    personagem VARCHAR(100) NOT NULL,
    titulo VARCHAR(150) DEFAULT '',
    editora VARCHAR(100) NOT NULL,
    numero INT NOT NULL,
    ano INT DEFAULT NULL,
    possui TINYINT(1) DEFAULT 0,
    observacoes TEXT
);

-- Exemplo de dados iniciais
INSERT INTO gibis (personagem, editora, numero, possui)
VALUES
('Mônica', 'Globo', 1, 1),
('Cebolinha', 'Globo', 1, 0);
