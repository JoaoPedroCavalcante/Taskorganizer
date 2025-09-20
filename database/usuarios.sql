-- Banco de dados para autenticação de usuários - TaskOrganizer
-- Criado em: 2025-09-20

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS taskorganizer CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
USE taskorganizer;

-- Tabela de usuários
CREATE TABLE usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    sobrenome VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL, -- hash bcrypt
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    ultimo_login DATETIME NULL,
    token_lembrar VARCHAR(255) NULL, -- para funcionalidade "lembrar-me"
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Índices para performance
    INDEX idx_usuarios_email (email),
    INDEX idx_usuarios_ativo (ativo),
    INDEX idx_usuarios_token (token_lembrar)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela para redefinição de senha
CREATE TABLE redefinicao_senha (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    token VARCHAR(255) NOT NULL,
    expira_em DATETIME NOT NULL,
    usado TINYINT(1) NOT NULL DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Índices
    INDEX idx_rs_email (email),
    INDEX idx_rs_token (token),
    INDEX idx_rs_expira (expira_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de sessões (opcional - para controle avançado de sessões)
CREATE TABLE sessoes (
    id VARCHAR(128) NOT NULL PRIMARY KEY,
    usuario_id INT UNSIGNED NULL,
    dados TEXT NOT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    ultimo_acesso TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Foreign key
    CONSTRAINT fk_sessoes_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    
    -- Índices
    INDEX idx_sessoes_usuario (usuario_id),
    INDEX idx_sessoes_acesso (ultimo_acesso)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- Inserir usuário administrador padrão
-- Senha: admin123 (hash bcrypt)
INSERT INTO usuarios (nome, sobrenome, email, senha) VALUES 
('Admin', 'Sistema', 'admin@taskorganizer.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Exemplo de usuário teste
-- Senha: 123456 (hash bcrypt)  
INSERT INTO usuarios (nome, sobrenome, email, senha) VALUES 
('João', 'Silva', 'joao@teste.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm');