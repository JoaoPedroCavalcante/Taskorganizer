-- Script de criação do banco de dados para o Sistema de Tarefas
-- Projeto Portfolio DevOps

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS `todo_app` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `todo_app`;

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_email` (`email`),
    INDEX `idx_remember_token` (`remember_token`)
);

-- Tabela de tarefas (estrutura básica para futuras implementações)
CREATE TABLE IF NOT EXISTS `tasks` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `status` ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending',
    `priority` ENUM('low', 'medium', 'high') DEFAULT 'medium',
    `due_date` DATE NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_priority` (`priority`)
);

-- Inserir usuário de demonstração
-- Senha: password (será hashada pela aplicação)
INSERT INTO `users` (`username`, `email`, `password`) VALUES 
('Administrador', 'admin@todoapp.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE username = username;

-- Inserir algumas tarefas de exemplo
INSERT INTO `tasks` (`user_id`, `title`, `description`, `status`, `priority`, `due_date`) VALUES 
(1, 'Configurar Ambiente Docker', 'Criar Dockerfile e docker-compose.yml para containerização completa da aplicação', 'pending', 'high', DATE_ADD(CURDATE(), INTERVAL 2 DAY)),
(1, 'Implementar CRUD Completo', 'Desenvolver todas as operações CRUD para o sistema de tarefas com validação', 'in_progress', 'high', DATE_ADD(CURDATE(), INTERVAL 3 DAY)),
(1, 'Setup GitHub Actions', 'Configurar pipeline de CI/CD com testes automatizados e deploy', 'pending', 'medium', DATE_ADD(CURDATE(), INTERVAL 5 DAY)),
(1, 'Deploy AWS EC2', 'Configurar instância gratuita na AWS e automatizar deploy', 'pending', 'high', DATE_ADD(CURDATE(), INTERVAL 7 DAY)),
(1, 'Documentação do Projeto', 'Criar README detalhado e documentação técnica', 'completed', 'low', DATE_SUB(CURDATE(), INTERVAL 1 DAY)),
(1, 'Testes Unitários', 'Implementar testes automatizados para validação do código', 'pending', 'medium', DATE_ADD(CURDATE(), INTERVAL 10 DAY))
ON DUPLICATE KEY UPDATE title = title;

-- Verificar dados inseridos
SELECT 'Usuários cadastrados:' as info;
SELECT id, username, email, created_at FROM users;

SELECT 'Tarefas de exemplo:' as info;
SELECT id, title, status, priority, due_date FROM tasks WHERE user_id = 1;