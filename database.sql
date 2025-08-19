
CREATE DATABASE IF NOT EXISTS campeonato_futbol CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE campeonato_futbol;

CREATE TABLE IF NOT EXISTS clube (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cidade VARCHAR(100) NOT NULL,
    estado VARCHAR(50) NOT NULL,
    fundacao DATE,
    estadio VARCHAR(100),
    capacidade_estadio INT,
    tecnico VARCHAR(100),
    presidente VARCHAR(100),
    site_oficial VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO clube (nome, cidade, estado, fundacao, estadio, capacidade_estadio, tecnico, presidente, site_oficial) VALUES
('Flamengo', 'Rio de Janeiro', 'RJ', '1895-11-17', 'Maracanã', 78838, 'Tite', 'Rodolfo Landim', 'https://www.flamengo.com.br'),
('Palmeiras', 'São Paulo', 'SP', '1914-08-26', 'Allianz Parque', 43713, 'Abel Ferreira', 'Leila Pereira', 'https://www.palmeiras.com.br'),
('Corinthians', 'São Paulo', 'SP', '1910-09-01', 'Neo Química Arena', 49205, 'Mano Menezes', 'Augusto Melo', 'https://www.corinthians.com.br'),
('São Paulo', 'São Paulo', 'SP', '1930-01-25', 'Morumbi', 67428, 'Luis Zubeldía', 'Julio Casares', 'https://www.saopaulofc.net'),
('Santos', 'Santos', 'SP', '1912-04-14', 'Vila Belmiro', 16068, 'Fábio Carille', 'Marcelo Teixeira', 'https://www.santosfc.com.br');

