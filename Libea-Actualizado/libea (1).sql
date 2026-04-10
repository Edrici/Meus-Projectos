-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 19, 2025 at 05:22 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `libea`
--

-- --------------------------------------------------------

--
-- Table structure for table `aluno`
--

CREATE TABLE `aluno` (
  `id` int NOT NULL,
  `candidato_id` int NOT NULL,
  `pessoa_id` int NOT NULL,
  `data_criacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `data_alteracao` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `aluno`
--

INSERT INTO `aluno` (`id`, `candidato_id`, `pessoa_id`, `data_criacao`, `data_alteracao`) VALUES
(2, 5, 24, '2025-05-19 04:49:57', '2025-05-19 04:49:57'),
(3, 6, 25, '2025-05-19 05:21:51', '2025-05-19 05:21:51');

-- --------------------------------------------------------

--
-- Table structure for table `candidato`
--

CREATE TABLE `candidato` (
  `id` int NOT NULL,
  `nome` varchar(500) NOT NULL,
  `nome_pai` varchar(250) NOT NULL,
  `nome_mae` varchar(250) NOT NULL,
  `media_final` int NOT NULL,
  `curso_id` int NOT NULL,
  `foto` varchar(500) NOT NULL COMMENT 'Foto do candidato',
  `anexo_bi` varchar(500) NOT NULL COMMENT 'PDF do BI',
  `anexo_cert` varchar(500) NOT NULL COMMENT 'PDF do certificado',
  `data_criacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `data_alteracao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `sexo` enum('M','F') NOT NULL,
  `nacionalidade` varchar(100) NOT NULL,
  `morada` text NOT NULL,
  `classe` int NOT NULL,
  `periodo` int DEFAULT NULL,
  `trabalha` tinyint(1) NOT NULL DEFAULT '0',
  `tipo_trabalho` enum('proprio','outrem') DEFAULT NULL,
  `ocupacao` varchar(255) DEFAULT NULL,
  `situacao_militar` varchar(255) DEFAULT NULL,
  `tem_irmaos` tinyint(1) NOT NULL DEFAULT '0',
  `problemas_medicos` tinyint(1) NOT NULL DEFAULT '0',
  `apto_ed_fisica` tinyint(1) NOT NULL DEFAULT '1',
  `enc_nome` varchar(255) NOT NULL,
  `enc_parentesco` varchar(100) NOT NULL,
  `enc_morada` text NOT NULL,
  `enc_telemovel` varchar(20) NOT NULL,
  `enc_email` varchar(255) DEFAULT NULL,
  `enc_empresa` varchar(255) DEFAULT NULL,
  `enc_ocupacao` varchar(255) NOT NULL,
  `observacoes` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `candidato`
--

INSERT INTO `candidato` (`id`, `nome`, `nome_pai`, `nome_mae`, `media_final`, `curso_id`, `foto`, `anexo_bi`, `anexo_cert`, `data_criacao`, `data_alteracao`, `sexo`, `nacionalidade`, `morada`, `classe`, `periodo`, `trabalha`, `tipo_trabalho`, `ocupacao`, `situacao_militar`, `tem_irmaos`, `problemas_medicos`, `apto_ed_fisica`, `enc_nome`, `enc_parentesco`, `enc_morada`, `enc_telemovel`, `enc_email`, `enc_empresa`, `enc_ocupacao`, `observacoes`) VALUES
(5, 'Debitis est volupta', 'Animi praesentium t', 'Officia quos quis qu', 0, 44, '/upload/fotos/candidatos/682aaf6ff0fcc.jpg', '/upload/documentos/candidatos/682aaf6ff13c0.pdf', '/upload/documentos/candidatos/682aaf6ff192b.pdf', '2025-05-19 04:11:28', '2025-05-19 04:11:28', 'M', 'Numquam Nam aliquid', 'Omnis qui architecto', 12, 1, 1, 'proprio', 'Omnis quo ea autem q', 'Nulla amet fugiat a', 1, 1, 1, 'Est minima cupiditat', 'In velit velit rem', 'Velit voluptate ipsa', '+1 (383) 641-3369', 'patriciomuzubisimao@gmail.com', 'Ipsum est corrupti', 'Eiusmod eum commodo', 'Quidem aperiam asper'),
(6, 'Omnis officia ab pla', 'Nulla aut est molest', 'Ullamco quo odit dol', 0, 45, '/upload/fotos/candidatos/682abe5057f9e.png', '/upload/documentos/candidatos/682abe5059c3e.pdf', '/upload/documentos/candidatos/682abe505a309.pdf', '2025-05-19 05:14:56', '2025-05-19 05:14:56', 'M', 'Obcaecati vitae nost', 'Nostrum voluptatem', 10, 1, 1, 'proprio', 'Dolorem mollitia opt', 'Doloremque consequat', 1, 1, 1, 'Excepteur placeat c', 'Dignissimos et lauda', 'Quia consequat Temp', '+1 (108) 711-9042', 'lysu@mailinator.com', 'Ad voluptatem hic vo', 'Qui sed consequatur', 'Numquam animi dolor');

-- --------------------------------------------------------

--
-- Table structure for table `curso`
--

CREATE TABLE `curso` (
  `id` int NOT NULL,
  `nome` varchar(250) NOT NULL,
  `sigla` varchar(250) NOT NULL,
  `data_criacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `data_alteracao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `foto` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `campo_area` varchar(255) NOT NULL,
  `descricao` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `curso`
--

INSERT INTO `curso` (`id`, `nome`, `sigla`, `data_criacao`, `data_alteracao`, `foto`, `campo_area`, `descricao`) VALUES
(44, 'Gestão de Empresas', 'G.E', '2025-05-14 20:04:10', '2025-05-14 20:04:10', 'upload/fotos/cursos/6824f73a8e4b4.png', 'Gestão e Administração', NULL),
(45, 'Informática de Gestão', 'INFOA', '2025-05-14 20:28:05', '2025-05-14 20:28:05', 'upload/fotos/cursos/68251118c6564.png', 'Tecnologia e Gestão', 'No Instituto Técnico de Administração, Gestão e Serviços Libea, o curso de Informática de Gestão prepara os estudantes para dominar as tecnologias que impulsionam o mercado. Com foco em habilidades técnicas e gerenciais, os alunos aprendem a desenvolver soluções digitais, administrar sistemas de informação e otimizar processos empresariais através da tecnologia.'),
(46, 'Contabilidade e Gestão', 'C.E', '2025-05-18 13:06:48', '2025-05-18 13:06:48', 'upload/fotos/cursos/6829db6894004.png', 'Gestão e Administração', 'Bom curso');

-- --------------------------------------------------------

--
-- Table structure for table `email_queue`
--

CREATE TABLE `email_queue` (
  `id` int NOT NULL,
  `email_to` varchar(255) NOT NULL,
  `name_to` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `template` varchar(100) DEFAULT NULL,
  `params` text,
  `priority` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `sent_at` timestamp NULL DEFAULT NULL,
  `status` enum('pending','sent','failed') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `email_queue`
--

INSERT INTO `email_queue` (`id`, `email_to`, `name_to`, `subject`, `message`, `template`, `params`, `priority`, `created_at`, `sent_at`, `status`) VALUES
(1, 'patriciomuzubisimao@gmail.com', 'Omnis officia ab pla', 'Confirmação de Inscrição - LIBEA Grupo', '\n            <h2>Confirmação de Inscrição</h2>\n            <p>Prezado(a) <strong>Omnis officia ab pla</strong>,</p>\n            <p>Sua inscrição foi recebida com sucesso!</p>\n            <p><strong>Código de Inscrição:</strong> INS682ABE50633CB</p>\n            <p>Em breve você receberá um email com mais detalhes sobre seu processo de inscrição.</p>\n            <p>Atenciosamente,<br>\n            <strong>Equipe LIBEA Grupo</strong></p>\n            ', 'inscricao', '{\"codigo_inscricao\":\"INS682ABE50633CB\"}', 1, '2025-05-19 05:14:56', '2025-05-19 05:15:16', 'sent'),
(2, 'patriciomuzubisimao@gmail.com', 'Omnis officia ab pla', 'Matrícula Confirmada - LIBEA Grupo', '\n            <h2>Matrícula Confirmada!</h2>\n            <p>Prezado(a) <strong>Omnis officia ab pla</strong>,</p>\n            <p>Sua matrícula foi confirmada com sucesso!</p>\n            <p><strong>Código de Inscrição:</strong> INS682ABE50633CB</p>\n            <p>Em breve você receberá um email com os detalhes completos da sua matrícula.</p>\n            <p>Seja bem-vindo(a) à família LIBEA!</p>\n            <p>Atenciosamente,<br>\n            <strong>Equipe LIBEA Grupo</strong></p>\n            ', 'matricula_confirmada', '{\"codigo_inscricao\":\"INS682ABE50633CB\"}', 1, '2025-05-19 05:20:35', '2025-05-19 05:20:50', 'sent'),
(3, 'lysu@mailinator.com', 'Omnis officia ab pla', 'Turma Atribuída - LIBEA Grupo', '\n            <h2>Sua Turma foi Atribuída!</h2>\n            <p>Prezado(a) <strong>Omnis officia ab pla</strong>,</p>\n            <p>Temos o prazer de informar que você foi atribuído(a) a uma turma!</p>\n            <p><strong>Turma:</strong> G.E</p>\n            <p><strong>Sala:</strong> 10</p>\n            <p><strong>Turno:</strong> Manhã</p>\n            <p>Em breve você receberá um email com mais detalhes sobre sua turma e início das aulas.</p>\n            <p>Atenciosamente,<br>\n            <strong>Equipe LIBEA Grupo</strong></p>\n            ', 'turma_atribuida', '{\"codigo_inscricao\":\"INS682ABE50633CB\",\"turma_nome\":\"G.E\",\"sala_nome\":\"10\",\"horario\":\"Manh\\u00e3\"}', 1, '2025-05-19 05:21:51', NULL, 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `evento`
--

CREATE TABLE `evento` (
  `id` int NOT NULL,
  `titulo` varchar(500) NOT NULL,
  `descricao` text NOT NULL,
  `foto` varchar(500) NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_termino` time NOT NULL,
  `data` date NOT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `data_alteracao` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `local` varchar(500) NOT NULL,
  `usuario_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `evento`
--

INSERT INTO `evento` (`id`, `titulo`, `descricao`, `foto`, `hora_inicio`, `hora_termino`, `data`, `data_criacao`, `data_alteracao`, `local`, `usuario_id`) VALUES
(9, 'Feira de Empreendedorismo', 'Cada turma trará uma ideia de negócio, e fará uma exposição do mesmo', 'upload/fotos/eventos/6827751cbf061.png', '07:00:00', '13:00:00', '2025-05-12', '2025-05-16 16:25:48', '2025-05-16 16:25:48', 'Insitituto Libea', 1),
(10, 'Dia da África', 'Cada turma  trará comidas de diferentes regios de África', 'upload/fotos/eventos/68279e94d3740.png', '07:00:00', '12:00:00', '2025-06-23', '2025-05-16 19:22:44', '2025-05-16 19:22:44', 'Insitituto Libea', 1);

-- --------------------------------------------------------

--
-- Table structure for table `funcionario`
--

CREATE TABLE `funcionario` (
  `id` int NOT NULL,
  `num_agente` int NOT NULL,
  `cargo` varchar(150) NOT NULL,
  `pessoa_id` int NOT NULL,
  `data_criacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `data_alteracao` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `funcionario`
--

INSERT INTO `funcionario` (`id`, `num_agente`, `cargo`, `pessoa_id`, `data_criacao`, `data_alteracao`) VALUES
(8, 14, 'Professor', 10, '2025-04-26 14:29:41', '2025-04-26 14:29:41'),
(15, 152489, 'Professor', 17, '2025-05-18 13:39:48', '2025-05-18 13:39:48');

-- --------------------------------------------------------

--
-- Table structure for table `inscricao`
--

CREATE TABLE `inscricao` (
  `id` int NOT NULL,
  `candidato_id` int NOT NULL,
  `curso_id` int NOT NULL,
  `estado` int NOT NULL DEFAULT '0',
  `data_criacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `data_alteracao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `codigo_inscricao` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `estado_pagamento` varchar(20) DEFAULT 'pendente',
  `anexo_comprovativo` varchar(500) DEFAULT NULL,
  `comprovativo_pagamento` varchar(255) DEFAULT NULL,
  `data_upload_comprovativo` timestamp NULL DEFAULT NULL,
  `data_pagamento` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `inscricao`
--

INSERT INTO `inscricao` (`id`, `candidato_id`, `curso_id`, `estado`, `data_criacao`, `data_alteracao`, `codigo_inscricao`, `estado_pagamento`, `anexo_comprovativo`, `comprovativo_pagamento`, `data_upload_comprovativo`, `data_pagamento`) VALUES
(4, 5, 44, 5, '2025-05-19 04:11:28', '2025-05-19 04:49:57', 'INS682AAF7007343', 'pendente', NULL, '/upload/comprovantes/682ab07a0c449_FATURA PROFORMA.pdf', '2025-05-19 04:15:54', '2025-05-19 04:16:46'),
(5, 6, 45, 5, '2025-05-19 05:14:56', '2025-05-19 05:21:51', 'INS682ABE50633CB', 'pendente', NULL, '/upload/comprovantes/682abf24f02f4_FATURA PROFORMA.pdf', '2025-05-19 05:18:28', '2025-05-19 05:18:53');

-- --------------------------------------------------------

--
-- Table structure for table `matricula`
--

CREATE TABLE `matricula` (
  `id` int NOT NULL,
  `aluno_id` int NOT NULL,
  `curso_id` int NOT NULL,
  `turma_id` int NOT NULL,
  `data_criacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `data_alteracao` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `matricula`
--

INSERT INTO `matricula` (`id`, `aluno_id`, `curso_id`, `turma_id`, `data_criacao`, `data_alteracao`) VALUES
(1, 2, 44, 5, '2025-05-19 04:49:57', '2025-05-19 04:49:57'),
(2, 3, 45, 7, '2025-05-19 05:21:51', '2025-05-19 05:21:51');

-- --------------------------------------------------------

--
-- Table structure for table `noticia`
--

CREATE TABLE `noticia` (
  `id` int NOT NULL,
  `titulo` varchar(500) NOT NULL,
  `foto` varchar(500) NOT NULL,
  `descricao` text NOT NULL,
  `usuario_id` int NOT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `data_alteracao` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `noticia`
--

INSERT INTO `noticia` (`id`, `titulo`, `foto`, `descricao`, `usuario_id`, `data_criacao`, `data_alteracao`) VALUES
(18, 'Inicio das Provas', 'upload/fotos/noticias/682a0ce78a027.png', 'Na proxima semana iniciam as provas, ou seja no dia 19 do mês em cursi até o dia 26', 1, '2025-05-16 17:40:02', '2025-05-16 17:40:02'),
(20, 'Dias de aulas', 'upload/fotos/noticias/6829f010e1b29.png', 'Estudar para transformar', 1, '2025-05-18 14:34:56', '2025-05-18 14:34:56');

-- --------------------------------------------------------

--
-- Table structure for table `pessoa`
--

CREATE TABLE `pessoa` (
  `id` int NOT NULL,
  `nome` varchar(250) NOT NULL,
  `data_nascimento` date NOT NULL,
  `endereco` varchar(250) NOT NULL,
  `telefone` varchar(100) NOT NULL,
  `genero` int NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `num_bi` varchar(14) NOT NULL,
  `data_criacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `data_alteracao` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pessoa`
--

INSERT INTO `pessoa` (`id`, `nome`, `data_nascimento`, `endereco`, `telefone`, `genero`, `email`, `num_bi`, `data_criacao`, `data_alteracao`) VALUES
(10, 'Elias Arcanjo', '2019-04-01', 'Voluptate minima des', '945691151', 0, 'kypyvim@mailinator.com', 'Quibusdam sint', '2025-04-26 14:29:41', '2025-04-26 14:29:41'),
(17, 'Edrici Sergio Sachombela', '2005-02-01', 'Futungo Faculdade', '945691151', 0, 'edricisergio2005@gmail.com', '15151458454455', '2025-05-18 13:39:48', '2025-05-18 13:39:48'),
(24, 'Debitis est volupta', '2025-05-19', 'Omnis qui architecto', '+1 (383) 641-3369', 1, 'patriciomuzubisimao@gmail.com', 'Pendente', '2025-05-19 04:49:57', '2025-05-19 04:49:57'),
(25, 'Omnis officia ab pla', '2025-05-19', 'Nostrum voluptatem', '+1 (108) 711-9042', 1, 'lysu@mailinator.com', 'Pendente', '2025-05-19 05:21:51', '2025-05-19 05:21:51');

-- --------------------------------------------------------

--
-- Table structure for table `sala`
--

CREATE TABLE `sala` (
  `id` int NOT NULL,
  `referencia` varchar(250) NOT NULL,
  `capacidade` int NOT NULL,
  `data_criacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `data_alteracao` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sala`
--

INSERT INTO `sala` (`id`, `referencia`, `capacidade`, `data_criacao`, `data_alteracao`) VALUES
(10, '12', 12, '2025-04-17 15:07:06', '2025-04-17 15:07:06'),
(11, '11', 13, '2025-04-17 15:07:24', '2025-04-17 15:07:24'),
(15, '10', 23, '2025-04-20 11:51:50', '2025-04-20 11:51:50');

-- --------------------------------------------------------

--
-- Table structure for table `seguranca`
--

CREATE TABLE `seguranca` (
  `id` int NOT NULL,
  `uid` int NOT NULL,
  `bid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tempo` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seguranca`
--

INSERT INTO `seguranca` (`id`, `uid`, `bid`, `tempo`) VALUES
(10, 1, 'e37fa57b95b7c75d7386a10454d736a8', 1745804602),
(11, 1, '68a2a84eb685f2b4f43433fffe2eddbbb7a2c6cfd7842de45562564756f3ae2d', 1746243412),
(12, 1, '02299eb49ffa2e6bfc219176bb83f2dfd70b226a99abe8e2ad2442365f1be298', 1746960929),
(13, 1, 'b8812144fdca7d044520952f84d55a3ebf27df73f1efcfe53bd6c750bb73089d', 1747574341),
(14, 1, '8abb986beb7dc1c2bf735bb489d41911c4fee252ae4492a6d16c49e06d7d9fa4', 1747578982),
(15, 1, '4b6af9f92014c8cdfdb4c5b81d94e8f3e768e5bbd85256631d763a37664e5564', 1747596565),
(16, 1, 'c8be2d4a21ece8df6959ee1f6d4849641ed589db287a0db41dab4ee5dd9b219d', 1747625269),
(17, 1, '41db90643b017e4f25ac6ff5e2ac1d53fd3e58112918e194d688598aedfa5ee5', 1747625405);

-- --------------------------------------------------------

--
-- Table structure for table `testemunho`
--

CREATE TABLE `testemunho` (
  `id` int NOT NULL,
  `nome_autor` varchar(255) NOT NULL,
  `cargo` varchar(255) NOT NULL,
  `descricao` varchar(500) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `data_alteracao` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `usuario_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `testemunho`
--

INSERT INTO `testemunho` (`id`, `nome_autor`, `cargo`, `descricao`, `foto`, `data_criacao`, `data_alteracao`, `usuario_id`) VALUES
(6, 'Emilia dos Santos', 'Encarregada', 'Um colégio incrivel e com competências!!', 'upload/fotos/testemunho/6827a02eaf06c.jpg', '2025-05-16 20:29:34', '2025-05-16 20:29:34', 1),
(7, 'Teresa da Silva', 'Encarregada', 'Um colégio incrivel e com competências!!', 'upload/fotos/testemunho/6827a04b9cfc0.jpg', '2025-05-16 20:30:03', '2025-05-16 20:30:03', 1);

-- --------------------------------------------------------

--
-- Table structure for table `turma`
--

CREATE TABLE `turma` (
  `id` int NOT NULL,
  `sigla` varchar(250) NOT NULL,
  `turno` varchar(100) NOT NULL,
  `sala_id` int NOT NULL,
  `data_criacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `data_alteracao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `curso_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `turma`
--

INSERT INTO `turma` (`id`, `sigla`, `turno`, `sala_id`, `data_criacao`, `data_alteracao`, `curso_id`) VALUES
(5, 'INFO-A', 'Manhã', 10, '2025-05-16 20:01:50', '2025-05-16 20:01:50', 45),
(7, 'G.E', 'Manhã', 15, '2025-05-16 20:03:39', '2025-05-16 20:03:39', 44);

-- --------------------------------------------------------

--
-- Table structure for table `usuario`
--

CREATE TABLE `usuario` (
  `id` int NOT NULL,
  `nome` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `usuario` varchar(250) NOT NULL,
  `senha` varchar(250) NOT NULL,
  `nivel_acesso` int NOT NULL,
  `funcionario_id` int NOT NULL,
  `data_criacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `data_alteracao` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `usuario`
--

INSERT INTO `usuario` (`id`, `nome`, `email`, `usuario`, `senha`, `nivel_acesso`, `funcionario_id`, `data_criacao`, `data_alteracao`) VALUES
(1, 'Admin', 'admin@gmail.com', 'admin', '$2y$10$6eksCjhlZAkORuwQFhQtXO7.4YnBSHkvDX3muOt8z8VnMSbiq4aAu', 0, 0, '2025-04-13 14:23:48', '2025-04-13 14:23:48'),
(8, 'Elias Arcanjo', 'kypyvim@mailinator.com', 'Fugit sequi velit ', 'aab3238922bcc25a6f606eb525ffdc56', 1, 8, '2025-04-26 14:29:41', '2025-04-26 14:29:41'),
(15, 'Edrici Sergio Sachombela', 'edricisergio2005@gmail.com', 'Edrici', '7d8d39116004c0df3b4a9e2e421dd2a2', 1, 15, '2025-05-18 13:39:48', '2025-05-18 13:39:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aluno`
--
ALTER TABLE `aluno`
  ADD PRIMARY KEY (`id`),
  ADD KEY `candidato_id` (`candidato_id`),
  ADD KEY `pessoa_id` (`pessoa_id`);

--
-- Indexes for table `candidato`
--
ALTER TABLE `candidato`
  ADD PRIMARY KEY (`id`),
  ADD KEY `curso_id` (`curso_id`);

--
-- Indexes for table `curso`
--
ALTER TABLE `curso`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `email_queue`
--
ALTER TABLE `email_queue`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `evento`
--
ALTER TABLE `evento`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `funcionario`
--
ALTER TABLE `funcionario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pessoa_id` (`pessoa_id`);

--
-- Indexes for table `inscricao`
--
ALTER TABLE `inscricao`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo_inscricao` (`codigo_inscricao`);

--
-- Indexes for table `matricula`
--
ALTER TABLE `matricula`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `noticia`
--
ALTER TABLE `noticia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `pessoa`
--
ALTER TABLE `pessoa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sala`
--
ALTER TABLE `sala`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `turma`
--
ALTER TABLE `turma`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_turma_curso` (`curso_id`),
  ADD KEY `sala_id` (`sala_id`);

--
-- Indexes for table `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aluno`
--
ALTER TABLE `aluno`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `candidato`
--
ALTER TABLE `candidato`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `curso`
--
ALTER TABLE `curso`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `email_queue`
--
ALTER TABLE `email_queue`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `evento`
--
ALTER TABLE `evento`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `funcionario`
--
ALTER TABLE `funcionario`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `inscricao`
--
ALTER TABLE `inscricao`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `matricula`
--
ALTER TABLE `matricula`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `noticia`
--
ALTER TABLE `noticia`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `pessoa`
--
ALTER TABLE `pessoa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `sala`
--
ALTER TABLE `sala`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `seguranca`
--
ALTER TABLE `seguranca`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `testemunho`
--
ALTER TABLE `testemunho`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `turma`
--
ALTER TABLE `turma`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aluno`
--
ALTER TABLE `aluno`
  ADD CONSTRAINT `aluno_ibfk_1` FOREIGN KEY (`candidato_id`) REFERENCES `candidato` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `aluno_ibfk_2` FOREIGN KEY (`pessoa_id`) REFERENCES `pessoa` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `candidato`
--
ALTER TABLE `candidato`
  ADD CONSTRAINT `candidato_ibfk_1` FOREIGN KEY (`curso_id`) REFERENCES `curso` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `funcionario`
--
ALTER TABLE `funcionario`
  ADD CONSTRAINT `funcionario_ibfk_1` FOREIGN KEY (`pessoa_id`) REFERENCES `pessoa` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `noticia`
--
ALTER TABLE `noticia`
  ADD CONSTRAINT `noticia_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `testemunho`
--
ALTER TABLE `testemunho`
  ADD CONSTRAINT `testemunho_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `turma`
--
ALTER TABLE `turma`
  ADD CONSTRAINT `fk_turma_curso` FOREIGN KEY (`curso_id`) REFERENCES `curso` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `turma_ibfk_1` FOREIGN KEY (`sala_id`) REFERENCES `sala` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
