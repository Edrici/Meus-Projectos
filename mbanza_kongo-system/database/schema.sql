-- ============================================================
--  MERCADO MBANZA KONGO — SCHEMA MySQL v1.0
--  Sistema de Gestão Financeira e Cadastro de Vendedores
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+01:00";  -- África/Luanda (WAT)

CREATE DATABASE IF NOT EXISTS `mercado_mk`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `mercado_mk`;

-- ──────────────────────────────────────────────────────────
--  TABELA: usuarios
--  Perfis: admin | operador
-- ──────────────────────────────────────────────────────────
CREATE TABLE `usuarios` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nome`          VARCHAR(120)  NOT NULL,
  `email`         VARCHAR(180)  NOT NULL UNIQUE,
  `senha_hash`    VARCHAR(255)  NOT NULL,
  `perfil`        ENUM('admin','operador') NOT NULL DEFAULT 'operador',
  `foto`          VARCHAR(255)  DEFAULT NULL,
  `ativo`         TINYINT(1)    NOT NULL DEFAULT 1,
  `ultimo_acesso` DATETIME      DEFAULT NULL,
  `token_reset`   VARCHAR(100)  DEFAULT NULL,
  `token_expira`  DATETIME      DEFAULT NULL,
  `criado_em`     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────────────────
--  TABELA: categorias
--  Tipos de produtos / zonas do mercado
-- ──────────────────────────────────────────────────────────
CREATE TABLE `categorias` (
  `id`        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nome`      VARCHAR(100) NOT NULL,
  `descricao` VARCHAR(255) DEFAULT NULL,
  `ativo`     TINYINT(1)   NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────────────────
--  TABELA: vendedores
--  Núcleo do sistema
-- ──────────────────────────────────────────────────────────
CREATE TABLE `vendedores` (
  `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `codigo_qr`       VARCHAR(30)   NOT NULL UNIQUE,  -- Ex: MMK-2026-0001
  `nome`            VARCHAR(150)  NOT NULL,
  `bi_cnh`          VARCHAR(30)   DEFAULT NULL,
  `telefone`        VARCHAR(25)   NOT NULL,
  `telefone2`       VARCHAR(25)   DEFAULT NULL,
  `bancada`         VARCHAR(20)   NOT NULL,          -- Ex: B-042
  `categoria_id`    INT UNSIGNED  DEFAULT NULL,
  `foto_path`       VARCHAR(255)  DEFAULT NULL,
  `taxa_mensal`     DECIMAL(10,2) NOT NULL DEFAULT 2500.00,  -- Kz
  `estado`          ENUM('regular','atrasado','critico','inativo') NOT NULL DEFAULT 'regular',
  `divida_total`    DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `ultimo_pagamento` DATE          DEFAULT NULL,
  `observacoes`     TEXT          DEFAULT NULL,
  `cadastrado_por`  INT UNSIGNED  DEFAULT NULL,
  `criado_em`       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em`   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`categoria_id`)   REFERENCES `categorias`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`cadastrado_por`) REFERENCES `usuarios`(`id`)   ON DELETE SET NULL,
  INDEX `idx_codigo_qr` (`codigo_qr`),
  INDEX `idx_bancada`   (`bancada`),
  INDEX `idx_estado`    (`estado`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────────────────
--  TABELA: pagamentos
--  Cada cobrança efectuada na caixa
-- ──────────────────────────────────────────────────────────
CREATE TABLE `pagamentos` (
  `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `referencia`      VARCHAR(30)   NOT NULL UNIQUE,  -- Ex: MMK-PAG-000001
  `vendedor_id`     INT UNSIGNED  NOT NULL,
  `operador_id`     INT UNSIGNED  NOT NULL,
  `valor`           DECIMAL(12,2) NOT NULL,
  `tipo_pagamento`  ENUM('dinheiro','multicaixa','transferencia','outro') NOT NULL DEFAULT 'dinheiro',
  `periodo_ref`     DATE          NOT NULL,          -- Mês/ano a que o pagamento se refere
  `observacoes`     VARCHAR(255)  DEFAULT NULL,
  `impresso`        TINYINT(1)    NOT NULL DEFAULT 0,
  `anulado`         TINYINT(1)    NOT NULL DEFAULT 0,
  `anulado_por`     INT UNSIGNED  DEFAULT NULL,
  `anulado_em`      DATETIME      DEFAULT NULL,
  `criado_em`       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`vendedor_id`) REFERENCES `vendedores`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`operador_id`) REFERENCES `usuarios`(`id`)   ON DELETE RESTRICT,
  FOREIGN KEY (`anulado_por`) REFERENCES `usuarios`(`id`)   ON DELETE SET NULL,
  INDEX `idx_vendedor`  (`vendedor_id`),
  INDEX `idx_operador`  (`operador_id`),
  INDEX `idx_criado_em` (`criado_em`),
  INDEX `idx_periodo`   (`periodo_ref`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────────────────
--  TABELA: dividas
--  Registo e controlo de dívidas por vendedor
-- ──────────────────────────────────────────────────────────
CREATE TABLE `dividas` (
  `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `vendedor_id`     INT UNSIGNED  NOT NULL,
  `valor_original`  DECIMAL(12,2) NOT NULL,
  `valor_pendente`  DECIMAL(12,2) NOT NULL,
  `periodo_ref`     DATE          NOT NULL,
  `estado`          ENUM('pendente','parcial','quitada') NOT NULL DEFAULT 'pendente',
  `dias_atraso`     INT           NOT NULL DEFAULT 0,
  `observacoes`     TEXT          DEFAULT NULL,
  `criado_em`       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em`   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`vendedor_id`) REFERENCES `vendedores`(`id`) ON DELETE RESTRICT,
  INDEX `idx_vendedor` (`vendedor_id`),
  INDEX `idx_estado`   (`estado`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────────────────
--  TABELA: logs_acesso
--  Auditoria de acessos e acções críticas
-- ──────────────────────────────────────────────────────────
CREATE TABLE `logs_acesso` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `usuario_id` INT UNSIGNED DEFAULT NULL,
  `accao`      VARCHAR(100) NOT NULL,  -- Ex: 'login', 'pagamento_registado', 'vendedor_criado'
  `tabela_ref` VARCHAR(50)  DEFAULT NULL,
  `id_ref`     INT UNSIGNED DEFAULT NULL,
  `ip`         VARCHAR(45)  DEFAULT NULL,
  `detalhes`   JSON         DEFAULT NULL,
  `criado_em`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_usuario` (`usuario_id`),
  INDEX `idx_criado`  (`criado_em`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────────────────
--  TABELA: configuracoes
--  Parâmetros globais do sistema
-- ──────────────────────────────────────────────────────────
CREATE TABLE `configuracoes` (
  `chave`  VARCHAR(80)  NOT NULL PRIMARY KEY,
  `valor`  TEXT         NOT NULL,
  `label`  VARCHAR(120) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────────────────
--  DADOS INICIAIS
-- ──────────────────────────────────────────────────────────

-- Categorias de produtos
INSERT INTO `categorias` (`nome`, `descricao`) VALUES
  ('Hortícolas e Legumes',  'Produtos hortícolas frescos'),
  ('Peixe e Carnes',        'Pescado e carnes diversas'),
  ('Panos e Tecidos',       'Tecidos capulana e afins'),
  ('Roupas e Calçado',      'Vestuário novo e usado'),
  ('Frutas',                'Frutas locais e importadas'),
  ('Produtos Secos',        'Feijão, arroz, fuba e similares'),
  ('Electrónica',           'Telemóveis, acessórios'),
  ('Artigos Diversos',      'Outros produtos');

-- Configurações base
INSERT INTO `configuracoes` (`chave`, `valor`, `label`) VALUES
  ('nome_mercado',     'Mercado Municipal de Mbanza Kongo', 'Nome do Mercado'),
  ('taxa_padrao',      '2500.00',  'Taxa mensal padrão (Kz)'),
  ('dias_atrasado',    '3',        'Dias para estado Atrasado'),
  ('dias_critico',     '7',        'Dias para estado Crítico'),
  ('prefixo_qr',       'MMK',      'Prefixo dos códigos QR'),
  ('rodape_factura',   'Mercado Municipal de Mbanza Kongo · Tel: +244 9XX XXX XXX', 'Rodapé da factura');

-- Usuário administrador padrão (senha: Admin@2026)
INSERT INTO `usuarios` (`nome`, `email`, `senha_hash`, `perfil`) VALUES
  ('Administrador', 'admin@mercadomk',
   '$2y$10$aigg4zSIiubKBWKQ2Y5B7uQkKeAn2lOE5oJgvbk3hu7Hc4pej2saa', 'admin');
