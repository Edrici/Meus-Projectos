-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 10, 2026 at 11:07 AM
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
-- Database: `intmain`
--

-- --------------------------------------------------------

--
-- Table structure for table `downloads_portfolio`
--

CREATE TABLE `downloads_portfolio` (
  `id` int NOT NULL,
  `data_download` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ip_usuario` varchar(50) NOT NULL,
  `tipo_navegador` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `downloads_portfolio`
--

INSERT INTO `downloads_portfolio` (`id`, `data_download`, `ip_usuario`, `tipo_navegador`) VALUES
(1, '2025-12-12 14:53:31', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),
(2, '2025-12-12 14:55:01', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),
(3, '2025-12-12 14:55:02', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),
(4, '2025-12-12 15:02:41', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),
(5, '2025-12-15 20:48:55', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),
(6, '2025-12-18 16:16:43', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),
(7, '2025-12-24 16:01:27', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),
(8, '2025-12-24 16:03:48', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),
(9, '2026-01-07 22:30:55', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36');

-- --------------------------------------------------------

--
-- Table structure for table `logs_login`
--

CREATE TABLE `logs_login` (
  `id` int NOT NULL,
  `admin_id` int NOT NULL,
  `ultimo_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `logs_login`
--

INSERT INTO `logs_login` (`id`, `admin_id`, `ultimo_login`) VALUES
(1, 1, '2025-12-20 15:39:27'),
(2, 1, '2025-12-20 15:46:09'),
(3, 1, '2025-12-24 13:52:21'),
(4, 1, '2025-12-24 14:22:37'),
(5, 1, '2025-12-24 15:03:32'),
(6, 1, '2025-12-25 18:55:14'),
(7, 1, '2025-12-25 18:57:03'),
(8, 1, '2025-12-25 19:03:58'),
(9, 1, '2025-12-26 00:34:36'),
(10, 1, '2025-12-26 11:20:55'),
(11, 1, '2025-12-26 15:08:28'),
(12, 1, '2025-12-26 17:47:33'),
(13, 1, '2025-12-26 17:47:58'),
(14, 1, '2025-12-26 18:21:34'),
(15, 1, '2025-12-26 18:23:25'),
(16, 1, '2025-12-26 18:24:19'),
(17, 1, '2025-12-27 08:37:27'),
(18, 1, '2025-12-27 08:47:00'),
(19, 1, '2025-12-27 08:50:32'),
(20, 1, '2025-12-27 08:56:17'),
(21, 1, '2025-12-27 09:00:33'),
(22, 1, '2025-12-27 09:10:42'),
(23, 1, '2025-12-27 09:27:20'),
(24, 1, '2025-12-27 09:29:00'),
(25, 1, '2025-12-27 09:31:06'),
(26, 1, '2025-12-27 09:53:50'),
(27, 1, '2025-12-27 09:57:44'),
(28, 1, '2025-12-27 13:47:30'),
(29, 1, '2025-12-27 13:49:36'),
(30, 1, '2025-12-27 13:50:40'),
(31, 1, '2025-12-28 09:01:45'),
(32, 1, '2025-12-28 09:34:33'),
(33, 1, '2025-12-28 10:04:23'),
(34, 1, '2025-12-29 19:37:12'),
(35, 1, '2025-12-29 23:23:31'),
(36, 1, '2025-12-30 08:49:33'),
(37, 1, '2025-12-31 08:39:44'),
(38, 1, '2026-01-01 13:49:39'),
(39, 1, '2026-01-01 17:07:19'),
(40, 1, '2026-01-02 19:49:59'),
(41, 1, '2026-01-02 21:27:02'),
(42, 1, '2026-01-03 13:11:23'),
(43, 1, '2026-01-04 18:00:17'),
(44, 1, '2026-01-04 19:09:39'),
(45, 1, '2026-01-04 19:10:14'),
(46, 1, '2026-01-04 19:10:37'),
(47, 1, '2026-01-04 19:12:21'),
(48, 1, '2026-01-04 19:20:41'),
(49, 1, '2026-01-04 19:25:33'),
(50, 1, '2026-01-07 19:37:20'),
(51, 1, '2026-01-07 19:49:12'),
(52, 1, '2026-01-07 21:31:20'),
(53, 1, '2026-01-07 23:25:37'),
(54, 1, '2026-01-07 23:26:53'),
(55, 1, '2026-01-07 23:27:25'),
(56, 1, '2026-01-10 08:06:38');

-- --------------------------------------------------------

--
-- Table structure for table `perfil`
--

CREATE TABLE `perfil` (
  `id` int NOT NULL,
  `foto` varchar(250) NOT NULL,
  `usuario_id` int NOT NULL,
  `actualizado_em` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `perfil`
--

INSERT INTO `perfil` (`id`, `foto`, `usuario_id`, `actualizado_em`) VALUES
(1, 'uploads/perfil/perfil_1_1768032311.jpeg', 1, '2026-01-10 08:05:11');

-- --------------------------------------------------------

--
-- Table structure for table `projecto`
--

CREATE TABLE `projecto` (
  `id` int NOT NULL,
  `imagem` varchar(250) NOT NULL,
  `usuario_id` int NOT NULL,
  `data_publicacao` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `titulo` varchar(255) NOT NULL,
  `categoria` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `seguranca`
--

CREATE TABLE `seguranca` (
  `id` int NOT NULL,
  `uid` int NOT NULL,
  `bid` varchar(100) NOT NULL,
  `tempo` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `seguranca`
--

INSERT INTO `seguranca` (`id`, `uid`, `bid`, `tempo`) VALUES
(1, 0, 'ee30d2222f7b125af33710568ea6161bd4bf4fbfd840c18d0e75f4d09d8bbb25', 1765388404),
(2, 0, 'b031d0091c3ef589608da85a995c9b06732cd4df3be37359cd3161313003853e', 1765388476),
(3, 0, '48eaafe5d2a69bb4fe74832f9c8b317f24f69bb9686f03c87f21cbff76cd2c3a', 1765388599),
(4, 0, '83456e0333c016c4ba91982e1e03590f401a0a231644280db810f56176e3fac6', 1765389279),
(5, 0, '14cab31aaf38313ce221e31136e56f73393ac1fed59d2de7d898c6d3248a956f', 1765546784),
(6, 0, '57c8effbaad8ee2739598242c77150ce6697eed323168b687a84b1edeede02e9', 1765547260),
(7, 0, '1863019d49228f6ad4ba33f0326ea77d48840e1d6947db79876b19f3f6a9884a', 1765547730),
(8, 0, '8f30edbd9005056b4f603c993a805faaca8bfbcca97ad3323f443d5d5105c52c', 1765548136),
(9, 0, '7918fed6b809bdacdb1144a3bde962c7274bffe40accd8ffd9ee155d98f513f8', 1765705288),
(10, 0, 'fc73dd362fb533cfaac6e12688a09661a637be79da57d4ee35b8707f497b0b48', 1765771052),
(11, 0, '33963ca8eb4e9c43ba0143ca5c4e4d269eb95151bfbaaa41ef8eb61bbdf5e9bc', 1765829376),
(12, 0, '4d01bd3a8f03dc22eb32ab9f70cec69d6eabc4ba4ad902eb1a97a8ffe555b5c3', 1765840347),
(13, 0, '944e80b35efd650e21378cbedb84c51f21e75ee59a47c2c54b7c20d3f70e505d', 1766070912),
(14, 0, '877aa22891ee2f520e0153c9d03ee32cca93e26c373e249d5eea1e2e76cd7ecb', 1766163900),
(15, 1, 'b06b4552f545da8debc52d75ef05938e5d084f2e0548306df7501593073a6ede', 1766237186),
(16, 1, 'aa0220f695df9bdc0800d9b1e9b87e3d4dfea994f280b693637131ae4304f118', 1766237677),
(17, 1, '246d533dda4b07b050d6482da20eb25dcce20b9d376c2244b009502247e1b06a', 1766245167),
(18, 1, 'f5656c6c6743cbb9c85dc4919c5b3f09defc27383e88d5edb102c8035e613131', 1766245570),
(19, 1, 'e9d9b8105bd4f450d79d171b9420ac3af5a042e8f5ad9ddfe21fd5773ebb3a4b', 1766584341),
(20, 1, 'd068c854f92c02a1ce8475175cb69ff5746ee380a3f1cfd8c1b75d8c8a4b84ad', 1766586157),
(21, 1, 'f9b255cd031b14dae45da9f5dbbc9553c441ddb69cb9e421a433a9e053c73fca', 1766588612),
(22, 1, 'aaf47c2a386fef08eb29dd5ceeda9e5ca8148319e066e8dbcb4729ef3929ec10', 1766688915),
(23, 1, 'a6f20958843c75128acaf822e00774fe665ef3fd4682ead0b499b78d586dc7bd', 1766689023),
(24, 1, '73e9ad8e38e8af75eb622699d6b0e6b8e6087c92d17735a83b89134e92396771', 1766689438),
(25, 1, '674711e304e4ac2df3efb87701af7c3c41c743dcdc0505ab879d1d6d9f45b1f7', 1766709276),
(26, 1, '151a0b1c29ae571bca1c72e65aedd991102d086f5efe297ead7948a7f37d57d3', 1766748055),
(30, 1, '0caba04c9a630a63daef746284991e8224f433e9ddb1b16fb97714271c31fdae', 1766773294),
(31, 1, 'ac43bcef9d3b8fe466ff0208baa06b6ad7dde36f417e19746d389cd6b6ba386f', 1766773405),
(32, 1, '1beead42a2daa4bc1a257626ee60304a1dcb15370de25221def8ded8d99df123', 1766773459),
(38, 1, '50803ddfee7536a63c984c42444b0210bd79ee4faa2320706e3c382e3e8af3a0', 1766843250),
(39, 1, '240d038ac1e00ac13dc8e513987049696d14d56022fe1e76ff07823780a7f50e', 1766843376),
(45, 1, '4f09ca49170e9fbe29abdbfcb24244322a01b45a7c9ad2a4ee324f45022654ea', 1767050611),
(46, 1, 'a4643ea77074cdf166f15788b28cd3d694732013f2a102524adf29704654d231', 1767084573),
(47, 1, 'e3f59caa9cebf3b516ab11e8f79e446d1dc30021a54a8611ad1ebfbd227ee123', 1767170385),
(48, 1, '2d29906bcba69473fa383b84da840e3086e30ad9f58450a8b15e14965cfdba1c', 1767275380),
(49, 1, '025c9070a01e7bd1337d8709ea949f03a9af58d966fe2b156b0d95641de56858', 1767287239),
(51, 1, '1fa080b35e990532786705dfe7fddaab88b2293cd37fbdd93210f62f742da44b', 1767389222),
(52, 1, 'd8d9be23aba5b066a33202ac3d14e1cc215bae63c26553a800b666bbd30374a4', 1767445884),
(59, 1, '075f5fad07ffff80eaefb8fb5b9409f433ce45389780960a922032dccfd2c29b', 1767554733),
(66, 1, '36ee1e098e4e36c6c90c01ed58401702ffd8f087e0aa78154c236eed99c1ec44', 1768032398);

-- --------------------------------------------------------

--
-- Table structure for table `testemunho`
--

CREATE TABLE `testemunho` (
  `id` int NOT NULL,
  `descricao` text NOT NULL,
  `nome` varchar(250) NOT NULL,
  `funcao` varchar(250) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `usuario_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuario`
--

CREATE TABLE `usuario` (
  `id` int NOT NULL,
  `usuario` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_as_cs NOT NULL,
  `senha` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_as_cs NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `usuario`
--

INSERT INTO `usuario` (`id`, `usuario`, `senha`) VALUES
(1, 'Admin', '$2y$10$mFOi.0xeZIC29mZG5.wCm.x4vARK9F3NpAQXiDF/4JKIxffdkEIHS');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `downloads_portfolio`
--
ALTER TABLE `downloads_portfolio`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `logs_login`
--
ALTER TABLE `logs_login`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `perfil`
--
ALTER TABLE `perfil`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `projecto`
--
ALTER TABLE `projecto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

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
-- AUTO_INCREMENT for table `downloads_portfolio`
--
ALTER TABLE `downloads_portfolio`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `logs_login`
--
ALTER TABLE `logs_login`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `perfil`
--
ALTER TABLE `perfil`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `projecto`
--
ALTER TABLE `projecto`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `seguranca`
--
ALTER TABLE `seguranca`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `testemunho`
--
ALTER TABLE `testemunho`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `logs_login`
--
ALTER TABLE `logs_login`
  ADD CONSTRAINT `logs_login_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `usuario` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `perfil`
--
ALTER TABLE `perfil`
  ADD CONSTRAINT `perfil_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `projecto`
--
ALTER TABLE `projecto`
  ADD CONSTRAINT `projecto_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `testemunho`
--
ALTER TABLE `testemunho`
  ADD CONSTRAINT `testemunho_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
