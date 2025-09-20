# Configuração do Banco de Dados - TaskOrganizer

## Instruções de Instalação

### 1. Configurar XAMPP/MySQL

1. Inicie o XAMPP
2. Ative os serviços Apache e MySQL
3. Acesse phpMyAdmin em: `http://localhost/phpmyadmin`

### 2. Criar o Banco de Dados

Execute o arquivo `usuarios.sql` no phpMyAdmin ou via linha de comando:

```bash
mysql -u root -p < database/usuarios.sql
```

### 3. Usuários de Teste

O arquivo `usuarios.sql` cria automaticamente:

**Administrador:**
- Email: `admin@taskorganizer.local`
- Senha: `admin123`

**Usuário Teste:**
- Email: `joao@teste.com` 
- Senha: `123456`

### 4. Estrutura das Tabelas

#### `usuarios`
- `id` - Chave primária
- `nome` - Primeiro nome
- `sobrenome` - Sobrenome  
- `email` - Email único (login)
- `senha` - Hash bcrypt da senha
- `ativo` - Status do usuário (1=ativo, 0=inativo)
- `ultimo_login` - Data/hora do último acesso
- `token_lembrar` - Token para "lembrar-me"
- `criado_em` / `atualizado_em` - Timestamps

#### `redefinicao_senha`
- Tokens para redefinição de senha
- Controle de expiração

#### `sessoes` 
- Controle avançado de sessões (opcional)
- Rastreamento de IP e User Agent

### 5. Configuração PHP

As configurações estão em `config/database.php`:
- Host: localhost
- Database: taskorganizer
- User: root  
- Password: (vazio por padrão no XAMPP)

### 6. Segurança

- Senhas são criptografadas com bcrypt
- Tokens de sessão são únicos
- Controle de expiração para redefinição de senhas