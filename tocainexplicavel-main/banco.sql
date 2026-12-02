CREATE DATABASE toca_inexplicavel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE toca_inexplicavel;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(20) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    aniversario DATE,
    interesses VARCHAR(300),
    acredita VARCHAR(10) DEFAULT 'talvez'
);

CREATE TABLE relatos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    autor VARCHAR(20) NOT NULL,
    titulo VARCHAR(80) NOT NULL,
    categoria VARCHAR(40) NOT NULL,
    texto TEXT NOT NULL,
    data VARCHAR(20) NOT NULL
);

-- Relatos de exemplo para o fórum não começar vazio.
INSERT INTO relatos (autor, titulo, categoria, texto, data) VALUES
('Skywatcher', 'Luzes sobre Varginha', 'OVNI / Alienígena', 'Três luzes paradas no céu, sem barulho nenhum. Depois sumiram de uma vez, como se alguém tivesse desligado.', '20/01/1996 22:10'),
('Madrugada_77', 'Passos no corredor às 3h', 'Fantasma', 'Moro sozinho e toda noite, no mesmo horário, ouço passos descendo o corredor. Hoje a porta do quarto abriu sozinha.', '02/03/1998 03:12'),
('Mothman_Fan', 'Vulto de olhos vermelhos na estrada', 'Criatura estranha', 'Voltando de viagem, vi uma silhueta enorme com olhos vermelhos na beira da pista. Meu pai jura que não viu nada.', '15/08/1999 23:40');
