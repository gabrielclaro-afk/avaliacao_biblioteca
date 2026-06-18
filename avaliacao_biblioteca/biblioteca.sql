
--Arquivo do banco de dados

CREATE DATABASE IF NOT EXISTS biblioteca
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE biblioteca;

DROP TABLE IF EXISTS livros;

CREATE TABLE livros (
    codigo                INT          NOT NULL AUTO_INCREMENT,
    titulo                VARCHAR(150) NOT NULL,
    autor                 VARCHAR(100) NOT NULL,
    ano_publicacao        INT          NOT NULL,
    quantidade_disponivel INT          NOT NULL,
    criado_em             TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--Livros que escolhi

INSERT INTO livros (titulo, autor, ano_publicacao, quantidade_disponivel) VALUES
('Fazedor de Velhos', 'Rodrigo Lacerda', 2008, 4),
('Entendendo Algoritmos: Um guia ilustrado para programadores e outros curiosos', 'Aditya Y. Bhargava', 2017, 6),
('O Espelho', 'Machado de Assis', 1882, 10),
('A Rosa do Povo', 'Carlos Drummond de Andrade', 1945, 0);
