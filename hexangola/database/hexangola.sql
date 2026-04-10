-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 10, 2026 at 12:18 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hexangola`
--

-- --------------------------------------------------------

--
-- Table structure for table `categoria`
--

CREATE TABLE `categoria` (
  `id` int NOT NULL,
  `nome` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categoria`
--

INSERT INTO `categoria` (`id`, `nome`) VALUES
(1, 'Identidade visual'),
(2, 'Sistema mobile');

-- --------------------------------------------------------

--
-- Table structure for table `cliente`
--

CREATE TABLE `cliente` (
  `id` int NOT NULL,
  `foto` varchar(500) NOT NULL,
  `usuario_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `envioemail`
--

CREATE TABLE `envioemail` (
  `id` int NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `assunto` varchar(200) DEFAULT NULL,
  `mensagem` text,
  `data_envio` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `envioemail`
--

INSERT INTO `envioemail` (`id`, `nome`, `email`, `assunto`, `mensagem`, `data_envio`) VALUES
(1, 'João Eliézer Ndombaxi António', 'teste@gmail.com', 'Id atque ut vel illo', 'Ipsa adipisci conse', '2026-04-09 13:57:12'),
(2, 'Latifah Moon', 'zekel@mailinator.com', 'Eos nostrud rerum n', 'Aut fugiat labore ut', '2026-04-09 14:12:18'),
(3, 'Latifah Moon', 'zekel@mailinator.com', 'Eos nostrud rerum n', 'Aut fugiat labore ut', '2026-04-09 14:12:36'),
(4, 'Kirk Harper', 'gijafehaw@mailinator.com', 'Aliquid molestiae es', 'Voluptatem perspicia', '2026-04-09 14:13:39'),
(5, 'Kirk Harper', 'gijafehaw@mailinator.com', 'Aliquid molestiae es', 'Voluptatem perspicia', '2026-04-09 14:31:20'),
(6, 'Fritz White', 'rysunu@mailinator.com', 'Placeat esse libero', 'Nihil ut laboriosam', '2026-04-09 14:41:07');

-- --------------------------------------------------------

--
-- Table structure for table `equipe`
--

CREATE TABLE `equipe` (
  `id` int NOT NULL,
  `nome` varchar(250) NOT NULL,
  `cargo` varchar(250) NOT NULL,
  `descricao` text NOT NULL,
  `foto` varchar(500) NOT NULL,
  `usuario_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `logs_login`
--

CREATE TABLE `logs_login` (
  `id` int NOT NULL,
  `admin_id` int NOT NULL,
  `ultimo_login` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `logs_login`
--

INSERT INTO `logs_login` (`id`, `admin_id`, `ultimo_login`) VALUES
(1, 1, '2026-03-31'),
(2, 1, '2026-03-31'),
(3, 1, '2026-03-31'),
(4, 1, '2026-03-31'),
(5, 1, '2026-03-31'),
(6, 1, '2026-04-02'),
(7, 1, '2026-04-03'),
(8, 1, '2026-04-05');

-- --------------------------------------------------------

--
-- Table structure for table `portfolio`
--

CREATE TABLE `portfolio` (
  `id` int NOT NULL,
  `nome` varchar(250) NOT NULL,
  `descricao` text NOT NULL,
  `foto` varchar(255) NOT NULL,
  `usuario_id` int NOT NULL,
  `ano` year DEFAULT (year(curdate())),
  `destaque` tinyint(1) DEFAULT '0',
  `categoria_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `portfolio`
--

INSERT INTO `portfolio` (`id`, `nome`, `descricao`, `foto`, `usuario_id`, `ano`, `destaque`, `categoria_id`) VALUES
(1, 'Ut blanditiis facili', 'Placeat deserunt er', 'pf_d6fae3644edb383b.jpg', 1, 1994, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `seguranca`
--

CREATE TABLE `seguranca` (
  `id` int NOT NULL,
  `uid` int NOT NULL,
  `bid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_as_ci NOT NULL,
  `tempo` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `seguranca`
--

INSERT INTO `seguranca` (`id`, `uid`, `bid`, `tempo`) VALUES
(5, 1, '52257b8cd647c4222e895e16980b25dec0486617c2c41df6f6fba4ff9e5623b6', 1774984522),
(6, 1, '4b7e0b64ef47d9b72e84911d02dba60454faa2e78bb12834ef0ecad5da180979', 1775090556),
(7, 1, 'a3dfc4df3fdf8b843322fdc8d9793ab5fba37e911af64b39ad1cc5a7061e5c9f', 1775243630),
(8, 1, 'a9f91197e52584cd631cfdeb46cb5b6ec56a7c4eb2da677d743b86e5c6d9c700', 1775422160);

-- --------------------------------------------------------

--
-- Table structure for table `testemunho`
--

CREATE TABLE `testemunho` (
  `id` int NOT NULL,
  `nome` varchar(250) NOT NULL,
  `cargo` varchar(500) NOT NULL,
  `descricao` text NOT NULL,
  `foto` varchar(500) NOT NULL,
  `usuario_id` int NOT NULL,
  `visivel` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuario`
--

CREATE TABLE `usuario` (
  `id` int NOT NULL,
  `usuario` varchar(250) NOT NULL,
  `senha` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `usuario`
--

INSERT INTO `usuario` (`id`, `usuario`, `senha`) VALUES
(1, 'Admin', '$2y$10$9HLjKxV1fdsuhCmEpg7OA.oNss4bz1Tt8uI72oGLyRk/4bcHOPYMm');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `envioemail`
--
ALTER TABLE `envioemail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `equipe`
--
ALTER TABLE `equipe`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `logs_login`
--
ALTER TABLE `logs_login`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `portfolio`
--
ALTER TABLE `portfolio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `categoria_id` (`categoria_id`);

--
-- Indexes for table `seguranca`
--
ALTER TABLE `seguranca`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testemunho`
--
ALTER TABLE `testemunho`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categoria`
--
ALTER TABLE `categoria`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cliente`
--
ALTER TABLE `cliente`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `envioemail`
--
ALTER TABLE `envioemail`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `equipe`
--
ALTER TABLE `equipe`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `logs_login`
--
ALTER TABLE `logs_login`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `portfolio`
--
ALTER TABLE `portfolio`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `seguranca`
--
ALTER TABLE `seguranca`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `testemunho`
--
ALTER TABLE `testemunho`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cliente`
--
ALTER TABLE `cliente`
  ADD CONSTRAINT `cliente_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `cliente` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `equipe`
--
ALTER TABLE `equipe`
  ADD CONSTRAINT `equipe_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `equipe` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `logs_login`
--
ALTER TABLE `logs_login`
  ADD CONSTRAINT `logs_login_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `usuario` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `portfolio`
--
ALTER TABLE `portfolio`
  ADD CONSTRAINT `portfolio_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `portfolio` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `portfolio_ibfk_2` FOREIGN KEY (`categoria_id`) REFERENCES `categoria` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `testemunho`
--
ALTER TABLE `testemunho`
  ADD CONSTRAINT `testemunho_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
