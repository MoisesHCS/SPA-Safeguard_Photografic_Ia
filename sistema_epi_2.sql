-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 16/05/2026 às 22:45
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `sistema_epi_2`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `deteccao`
--

CREATE TABLE `deteccao` (
  `id_deteccao` int(11) NOT NULL,
  `datahora_deteccao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `imagepath_deteccao` varchar(255) DEFAULT NULL,
  `id_funcionario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `epi`
--

CREATE TABLE `epi` (
  `id_epi` int(11) NOT NULL,
  `nome_epi` varchar(10) DEFAULT NULL,
  `descricao_epi` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `epi`
--

INSERT INTO `epi` (`id_epi`, `nome_epi`, `descricao_epi`) VALUES
(1, 'capacete', 'Capacete de Proteção'),
(2, 'bota', 'Botas de Segurança'),
(3, 'luva', 'Luvas de Proteção'),
(4, 'colete', 'Colete/Roupa de Sinalização');

-- --------------------------------------------------------

--
-- Estrutura para tabela `epi_deteccao`
--

CREATE TABLE `epi_deteccao` (
  `id_epi_deteccao` int(11) NOT NULL,
  `detectado_epi` tinyint(1) DEFAULT NULL,
  `id_deteccao` int(11) DEFAULT NULL,
  `id_epi` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `funcionario`
--

CREATE TABLE `funcionario` (
  `id_funcionario` int(11) NOT NULL,
  `nome_funcionario` varchar(30) DEFAULT NULL,
  `cargo_funcionario` varchar(30) DEFAULT NULL,
  `id_setor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `funcionario`
--

INSERT INTO `funcionario` (`id_funcionario`, `nome_funcionario`, `cargo_funcionario`, `id_setor`) VALUES
(1, 'Moises', 'Estagiário', 1),
(2, 'Anderson Pantolfi', 'Mecânico', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `itens_requisito`
--

CREATE TABLE `itens_requisito` (
  `id_epi` int(11) NOT NULL,
  `id_requisitos_setor` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `itens_requisito`
--

INSERT INTO `itens_requisito` (`id_epi`, `id_requisitos_setor`) VALUES
(1, 2),
(4, 1),
(4, 2);

-- --------------------------------------------------------

--
-- Estrutura para tabela `requisitos_setor`
--

CREATE TABLE `requisitos_setor` (
  `id_requisitos_setor` int(11) NOT NULL,
  `nome_requisitos_setor` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `requisitos_setor`
--

INSERT INTO `requisitos_setor` (`id_requisitos_setor`, `nome_requisitos_setor`) VALUES
(1, 'Requisitos Setor 1'),
(2, 'Requisitos Setor 2');

-- --------------------------------------------------------

--
-- Estrutura para tabela `setor`
--

CREATE TABLE `setor` (
  `id_setor` int(11) NOT NULL,
  `nome_setor` varchar(30) DEFAULT NULL,
  `id_requisitos_setor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `setor`
--

INSERT INTO `setor` (`id_setor`, `nome_setor`, `id_requisitos_setor`) VALUES
(1, 'Almoxarifado', 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `deteccao`
--
ALTER TABLE `deteccao`
  ADD PRIMARY KEY (`id_deteccao`),
  ADD KEY `id_funcionario` (`id_funcionario`);

--
-- Índices de tabela `epi`
--
ALTER TABLE `epi`
  ADD PRIMARY KEY (`id_epi`);

--
-- Índices de tabela `epi_deteccao`
--
ALTER TABLE `epi_deteccao`
  ADD PRIMARY KEY (`id_epi_deteccao`),
  ADD KEY `id_deteccao` (`id_deteccao`),
  ADD KEY `id_epi` (`id_epi`);

--
-- Índices de tabela `funcionario`
--
ALTER TABLE `funcionario`
  ADD PRIMARY KEY (`id_funcionario`),
  ADD KEY `id_setor` (`id_setor`);

--
-- Índices de tabela `itens_requisito`
--
ALTER TABLE `itens_requisito`
  ADD PRIMARY KEY (`id_epi`,`id_requisitos_setor`),
  ADD KEY `id_requisitos_setor` (`id_requisitos_setor`);

--
-- Índices de tabela `requisitos_setor`
--
ALTER TABLE `requisitos_setor`
  ADD PRIMARY KEY (`id_requisitos_setor`);

--
-- Índices de tabela `setor`
--
ALTER TABLE `setor`
  ADD PRIMARY KEY (`id_setor`),
  ADD KEY `id_requisitos_setor` (`id_requisitos_setor`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `deteccao`
--
ALTER TABLE `deteccao`
  MODIFY `id_deteccao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `epi`
--
ALTER TABLE `epi`
  MODIFY `id_epi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `epi_deteccao`
--
ALTER TABLE `epi_deteccao`
  MODIFY `id_epi_deteccao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `funcionario`
--
ALTER TABLE `funcionario`
  MODIFY `id_funcionario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `requisitos_setor`
--
ALTER TABLE `requisitos_setor`
  MODIFY `id_requisitos_setor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `setor`
--
ALTER TABLE `setor`
  MODIFY `id_setor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `deteccao`
--
ALTER TABLE `deteccao`
  ADD CONSTRAINT `deteccao_ibfk_1` FOREIGN KEY (`id_funcionario`) REFERENCES `funcionario` (`id_funcionario`);

--
-- Restrições para tabelas `epi_deteccao`
--
ALTER TABLE `epi_deteccao`
  ADD CONSTRAINT `epi_deteccao_ibfk_1` FOREIGN KEY (`id_deteccao`) REFERENCES `deteccao` (`id_deteccao`),
  ADD CONSTRAINT `epi_deteccao_ibfk_2` FOREIGN KEY (`id_epi`) REFERENCES `epi` (`id_epi`);

--
-- Restrições para tabelas `funcionario`
--
ALTER TABLE `funcionario`
  ADD CONSTRAINT `funcionario_ibfk_1` FOREIGN KEY (`id_setor`) REFERENCES `setor` (`id_setor`);

--
-- Restrições para tabelas `itens_requisito`
--
ALTER TABLE `itens_requisito`
  ADD CONSTRAINT `itens_requisito_ibfk_1` FOREIGN KEY (`id_epi`) REFERENCES `epi` (`id_epi`),
  ADD CONSTRAINT `itens_requisito_ibfk_2` FOREIGN KEY (`id_requisitos_setor`) REFERENCES `requisitos_setor` (`id_requisitos_setor`);

--
-- Restrições para tabelas `setor`
--
ALTER TABLE `setor`
  ADD CONSTRAINT `setor_ibfk_1` FOREIGN KEY (`id_requisitos_setor`) REFERENCES `requisitos_setor` (`id_requisitos_setor`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
