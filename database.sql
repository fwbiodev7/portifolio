-- Script para criar o banco de dados no XAMPP (localhost)

-- Cria o banco de dados se não existir
CREATE DATABASE IF NOT EXISTS `portifoliof` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `portifoliof`;

-- Tabela perfil
CREATE TABLE IF NOT EXISTS `perfil` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `descricao` text NOT NULL,
  `foto` varchar(255) DEFAULT 'default-avatar.png',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insere dados iniciais do perfil se estiver vazio
INSERT INTO `perfil` (`nome`, `descricao`, `foto`) 
SELECT 'Seu Nome', 'Olá! Sou um desenvolvedor focado em criar soluções incríveis.', 'default-avatar.png'
WHERE NOT EXISTS (SELECT 1 FROM `perfil` WHERE `id` = 1);

-- Tabela projetos
CREATE TABLE IF NOT EXISTS `projetos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(150) NOT NULL,
  `descricao` text NOT NULL,
  `foto` varchar(255) NOT NULL,
  `status` varchar(50) DEFAULT 'em desenvolvimento',
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- (Opcional) Inserir um projeto de exemplo para visualização
-- INSERT INTO `projetos` (`nome`, `descricao`, `foto`, `status`) VALUES
-- ('Projeto de Exemplo', 'Este é um projeto de exemplo para testar a exibição.', 'default-project.png', 'concluído');

-- Observação para o usuário:
-- Execute este script no PHPMyAdmin (http://localhost/phpmyadmin)
-- 1. Acesse o PHPMyAdmin
-- 2. Vá na aba "SQL"
-- 3. Cole este código e clique em "Executar"
