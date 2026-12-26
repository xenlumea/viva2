-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 08/12/2026 às 22:06
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12
SET
    SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

START TRANSACTION;

SET
    time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;

/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;

/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;

/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `viva`
--
-- --------------------------------------------------------
--
-- Estrutura para tabela `colaborador`
--
CREATE TABLE `colaborador` (
    `id` int(11) NOT NULL,
    `nome` varchar(50) NOT NULL,
    `email` varchar(100) NOT NULL,
    `senha` varchar(1000) NOT NULL,
    `master` varchar(1) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

--
-- Despejando dados para a tabela `colaborador`
--
INSERT INTO
    `colaborador` (`id`, `nome`, `email`, `senha`, `master`)
VALUES
    (1, 'Administrador', 'admin@gmail.com', '123', 'S'),
    (2, 'Emanuel', 'emanuel@email.com', '123', 'S'),
    (3, 'Carla Silva', 'carla@email.com', '123', 'S'),
    (4, 'Ana Souza', 'ana@email.com', '123', 'N'),
    (5, 'Pedro Santos', 'pedro@email.com', '123', 'N'),
    (
        6,
        'Mariana Oliveira',
        'mariana@email.com',
        '123',
        'N'
    ),
    (
        7,
        'Lucas Ferreira',
        'lucas@email.com',
        '123',
        'N'
    ),
    (
        8,
        'Juliana Costa',
        'juliana@email.com',
        '123',
        'N'
    ),
    (
        9,
        'Rafael Almeida',
        'rafael@email.com',
        '123',
        'N'
    ),
    (
        10,
        'Fernanda Lima',
        'fernanda@email.com',
        '123',
        'N'
    ),
    (
        11,
        'Gabriel Rodrigues',
        'gabriel@email.com',
        '123',
        'N'
    ),
    (
        12,
        'Camila Martins',
        'camila@email.com',
        '123',
        'N'
    ),
    (13, 'Luiz Inácio', 'luiz@email.com', '123', 'N'),
    (14, 'Tulio Tales', 'tulio@gmail.com', '', 'N'),
    (15, 'Joao Jonas', 'joao@gmail.com', '', 'N'),
    (39, 'Emanuel Dois', 'admin2@gmail.com', '', 'N'),
    (
        40,
        'aaaa',
        'aaaaaaaaaaaaaaaaaaaaaaaa@aaaaaaa',
        '',
        'N'
    );

--
-- Índices para tabelas despejadas
--
--
-- Índices de tabela `colaborador`
--
ALTER TABLE `colaborador` ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--
--
-- AUTO_INCREMENT de tabela `colaborador`
--
ALTER TABLE `colaborador` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 41;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;

/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;

/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
