-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 14-Dez-2026 às 00:10
-- Versão do servidor: 9.7.4
-- versão do PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de dados: `cltinder`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `candidatos`
--

DROP TABLE IF EXISTS `candidatos`;
CREATE TABLE IF NOT EXISTS `candidatos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_usuario` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_candidatos_email` (`email`),
  UNIQUE KEY `uq_candidatos_usuario` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `candidaturas`
--

DROP TABLE IF EXISTS `candidaturas`;
CREATE TABLE IF NOT EXISTS `candidaturas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_candidato` int DEFAULT NULL,
  `id_vaga` int DEFAULT NULL,
  `data` datetime NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_candidaturas_candidato_vaga` (`id_candidato`,`id_vaga`),
  KEY `idx_candidaturas_vaga` (`id_vaga`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `empresas`
--

DROP TABLE IF EXISTS `empresas`;
CREATE TABLE IF NOT EXISTS `empresas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cnpj` varchar(18) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cidade` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_usuario` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_empresas_cnpj` (`cnpj`),
  UNIQUE KEY `uq_empresas_usuario` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `empresas`
--

INSERT INTO `empresas` (`id`, `nome`, `cnpj`, `email`, `cidade`, `id_usuario`) VALUES
(3, 'CafeteirasTech', '34.656.879/3343-32', 'cafe@gmail.com', 'Lindoia', 507),
(5, 'CRUDmore', '34.323.879/3343-37', 'crud@gmail.com', 'Capivari', 509),
(6, 'WebSitesDevelopment', '78.753.238/3401-45', 'websitesdeveloplmente@gmail.com', 'Aracajú', 510);

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `usuario` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `senha` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_usuarios_usuario` (`usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=511 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `usuario`, `senha`, `tipo`) VALUES
(1, 'adminDu', 'admin', '$2y$10$/FBvLs48kpPIDyrqgLKc7.BteT.0VEVpuEccI7f5/hor/EC1kzNA2', 'admin'),
(506, 'Eduardo', 'duds', '$2y$10$Rn0/UTp0/s8aX1d5LE2sduv37U7Rf3H4OZjVBH0vLpq9Hn8BcUUu2', 'candidato'),
(507, 'CafeteirasTech', 'cafeTech', '$2y$10$l2n7h38cpqvEcxq0gd4jMeSaz6OHzxk8.dY5vhcGneyhFFsDOaf2.', 'empresa'),
(509, 'CRUDmore', 'crud', '$2y$10$0VK7drIEPKVFx4SmXbu/eeJk9620UmzGySwFkYk6KhrKud6X6Wl6W', 'empresa'),
(510, 'WebSitesDevelopment', 'websites', '$2y$10$JL16q8kjcQtMjpSMbWlqdOsSdtiKPlp9wrrxuPF2jjayVgsQmTdQ.', 'empresa');

-- --------------------------------------------------------

--
-- Estrutura da tabela `vagas`
--

DROP TABLE IF EXISTS `vagas`;
CREATE TABLE IF NOT EXISTS `vagas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_empresa` int DEFAULT NULL,
  `titulo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descricao` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `salario` decimal(10,2) DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_vagas_empresa` (`id_empresa`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `vagas`
--

INSERT INTO `vagas` (`id`, `id_empresa`, `titulo`, `descricao`, `salario`, `status`) VALUES
(1, NULL, 'Analista Júnior', 'Desenvolvedor/Analista Júnior em Python', 1200.00, 'Fechada'),
(2, NULL, 'Desenvolvedor Sênior', 'Desenvolver apps mobile em java', 5000.00, 'Fechada'),
(3, NULL, 'Tech Lead Java', 'Liderar uma equipe de plenos e sêniors para desenvolver aplicações desktop em java\r\nBenefícios:\r\n+ coxinha\r\n+ café\r\n+bebedouro\r\n+ day off', 3500.00, 'Fechada'),
(4, 3, 'Programador de cafeteira', 'Programar em C as cafeteiras da empresa', 3000.00, 'Aberta'),
(5, 3, 'Tech Lead Java', 'Liderar uma equipe de estagiarios e juniores para sistemas desktop java\r\nBenefícios:\r\n+ Coxinha + Coca todo dia\r\n+ Café \r\n+ Bebedouro COM água\r\n+ Day Off', 1620.00, 'Aberta'),
(6, 3, 'Analista Júnior', 'Analista de suporte júnior', 145.00, 'Aberta'),
(7, 3, 'Desenvolvedor backend Python', 'Criar CRUD todo santo dia e analisar dados com IA', 2000.00, 'Aberta'),
(8, 6, 'Desenvolvedor PHP Júnior', 'Dar manutenção em um sistema de 2009 sem documentação, criador saiu para tomar um café e nunca mais voltou. Exigimos 12 anos de experiência em CodeIgniter4. Benefícios: Pão de queijo na sexta; Cadeira com só uma roda quebrada; Wi-Fi quando o roteador colaborar', 2500.00, 'Aberta'),
(9, 6, 'Desenvolvedor Python', 'Escrever scripts que resolvem tudo, ate o que nmg sabia que tava quebrado. Se indentar com tab será convidado a se retirar. Benefícios: Café de coador (meia); Home office aos domingos; Kit de adesivos para o notebook', 4200.00, 'Aberta'),
(10, 6, 'Ninja JavaScript', 'Exibir elementos na tela usando 1.847 dependências e uma pasta node_modules de 2 GB. Terá que se atualizar toda semana para novas bibliotecas.\r\nBenefícios: Energético de cortesia; Fone com cancelamento de ruído; Vale-terapia', 3800.00, 'Aberta'),
(11, 6, 'Desenvolvedor Java ', '', 1620.00, 'Aberta'),
(12, 6, 'Programador C Gerenciador de Memória', 'Alocar e liberar memória na mão.  Benefícios: Pizza no deploy; Abraço do suporte nas quartas', 440.00, 'Aberta');

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `candidatos`
--
ALTER TABLE `candidatos`
  ADD CONSTRAINT `fk_candidatos_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Limitadores para a tabela `candidaturas`
--
ALTER TABLE `candidaturas`
  ADD CONSTRAINT `fk_candidaturas_candidatos_set_null` FOREIGN KEY (`id_candidato`) REFERENCES `candidatos` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_candidaturas_vagas_set_null` FOREIGN KEY (`id_vaga`) REFERENCES `vagas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Limitadores para a tabela `empresas`
--
ALTER TABLE `empresas`
  ADD CONSTRAINT `fk_empresas_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Limitadores para a tabela `vagas`
--
ALTER TABLE `vagas`
  ADD CONSTRAINT `fk_vagas_empresas` FOREIGN KEY (`id_empresa`) REFERENCES `empresas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
