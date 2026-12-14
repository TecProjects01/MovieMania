CREATE DATABASE IF NOT EXISTS `locadora_db`
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `locadora_db`;

CREATE TABLE `usuarios` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(100) NOT NULL,
  `usuario` VARCHAR(50) NOT NULL,
  `senha` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_usuarios_usuario` (`usuario`)
) ENGINE=InnoDB;

CREATE TABLE `categorias` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(50) NOT NULL,
  `descricao` VARCHAR(255) NULL,
  `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_categorias_nome` (`nome`)
) ENGINE=InnoDB;

CREATE TABLE `filmes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `categoria_id` INT UNSIGNED NOT NULL,
  `titulo` VARCHAR(150) NOT NULL,
  `sinopse` TEXT NULL,
  `ano_lancamento` YEAR NOT NULL,
  `diretor` VARCHAR(100) NULL,
  `valor_diaria` DECIMAL(8, 2) NOT NULL DEFAULT 5.00,
  `estoque` INT UNSIGNED NOT NULL DEFAULT 1,
  `capa_url` VARCHAR(255) NULL,
  `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_filmes_categoria`
    FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `locacoes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `filme_id` INT UNSIGNED NOT NULL,
  `cliente_nome` VARCHAR(100) NOT NULL,
  `cliente_telefone` VARCHAR(20) NULL,
  `data_locacao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `data_prevista_devolucao` DATETIME NOT NULL,
  `data_devolucao_real` DATETIME NULL,
  `valor_total` DECIMAL(8, 2) NOT NULL,
  `status` ENUM('ativa', 'devolvida', 'atrasada') NOT NULL DEFAULT 'ativa',
  `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_locacoes_filme`
    FOREIGN KEY (`filme_id`) REFERENCES `filmes` (`id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO `usuarios` (`nome`, `usuario`, `senha`) VALUES
('Administrador', 'admin', '$2y$10$8Wk/9x1O.E/h1.w7Q0xH1O8.qK4N/2j6yY8zP9xQ0rS1tU2vW3xY.');

INSERT INTO `categorias` (`nome`, `descricao`) VALUES
('Ação', 'Filmes com cenas de combate, perseguições e adrenalina.'),
('Ficção Científica', 'Tecnologia avançada, espaço e futuros distópicos.'),
('Suspense', 'Tramas de investigação, tensão psicológica e mistério.'),
('Comédia', 'Filmes focados em humor e situações leves.');

INSERT INTO `filmes` (`categoria_id`, `titulo`, `sinopse`, `ano_lancamento`, `diretor`, `valor_diaria`, `estoque`) VALUES
(2, 'Blade Runner 2049', 'Um novo blade runner descobre um segredo enterrado há muito tempo.', 2017, 'Denis Villeneuve', 7.50, 3),
(1, 'Mad Max: Estrada da Fúria', 'Em um mundo pós-apocalíptico, Max se junta a Furiosa para fugir de um líder tirano.', 2015, 'George Miller', 6.00, 5),
(3, 'Os Suspeitos', 'Quando sua filha desaparece, um pai desesperado toma a investigação nas próprias mãos.', 2013, 'Denis Villeneuve', 5.50, 2);
