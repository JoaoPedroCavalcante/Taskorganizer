# 📋 TaskOrganizer - Sistema de Gerenciamento de Tarefas

Sistema completo para organização de tarefas pessoais e planos de estudo, desenvolvido com arquitetura modular e design moderno.

## 🎨 Design & UI

- **Tema**: Dark Navy com acentos Cyan
- **Cores Principais**:
  - Navy Dark: `#0f172a`
  - Navy Medium: `#1e293b` 
  - Cyan Bright: `#00bcd4`
  - Cyan Dark: `#0891b2`
- **Tipografia**: Inter (Google Fonts)
- **Ícones**: Font Awesome 6.0

## 🏗️ Arquitetura do Projeto

### Estrutura de Pastas
```
ProjetoPraticodeDevOps_SistemadeTarefas/
├── public/                     # Assets públicos
│   ├── css/                    # CSS Modular
│   │   ├── variables.css       # Variáveis CSS (cores, fontes, etc)
│   │   ├── components.css      # Componentes (buttons, cards, forms)
│   │   ├── layout.css         # Layout e grid system
│   │   └── style.css          # CSS principal (importa todos)
│   └── js/                    # JavaScript Modular
│       ├── utils.js           # Utilitários globais
│       ├── components.js      # Classes de componentes
│       └── app.js            # Aplicação principal
├── index.php                 # Página inicial
├── auth.php                  # Processamento de autenticação
├── dashboard.php             # Dashboard do usuário
├── logout.php                # Logout do sistema
├── database.sql              # Schema do banco de dados
└── README.md                 # Esta documentação
```

### Arquitetura CSS Modular

**1. Variables.css**
- Sistema completo de CSS Custom Properties
- Paleta de cores dark navy/cyan
- Tipografia e espaçamentos
- Breakpoints responsivos

**2. Components.css**
- Sistemas de botões (primary, outline, full-width)
- Cards e containers
- Forms e inputs com validação visual
- Modals responsivos
- Sistema de notificações

**3. Layout.css**
- Grid system flexível
- Hero sections
- Utilitários responsivos
- Animações e transições

**4. Style.css**
- Arquivo principal que importa todos os módulos
- Efeitos avançados (glassmorphism, gradientes)
- Animações complexas

### Arquitetura JavaScript Modular

**1. Utils.js**
- Funções utilitárias globais (debounce, formatação)
- Sistema de validação
- Gerenciamento de notificações
- LocalStorage wrapper
- Helpers de DOM

**2. Components.js**
- Classe `Modal`: Gerenciamento de modais
- Classe `FormHandler`: Validação e envio de formulários
- Sistema de eventos centralizado

**3. App.js**
- Classe principal `TaskOrganizer`
- Inicialização da aplicação
- Gerenciamento de estado
- Integração entre componentes

## 🚀 Funcionalidades

### Sistema de Autenticação
- **Login**: Validação de e-mail e senha
- **Cadastro**: Registro com validação completa
- **Segurança**: Senhas hashadas, sessões PHP
- **UX**: Modais interativos, notificações visuais

### Interface do Usuário
- **Design Responsivo**: Mobile-first approach
- **Animações**: Fade-in, slide-up, floating elements
- **Tema Dark**: Interface moderna e confortável
- **Glassmorphism**: Efeitos de vidro e blur
- **Micro-interações**: Hover effects, loading states

### Recursos Técnicos
- **Validação em Tempo Real**: Formulários com feedback instantâneo
- **Sistema de Notificações**: Toast notifications customizadas
- **LocalStorage**: Persistência de dados do usuário
- **Lazy Loading**: Carregamento otimizado de recursos

## 🛠️ Tecnologias

### Backend
- **PHP 8+**: Lógica de servidor
- **MySQL**: Banco de dados
- **Sessões PHP**: Gerenciamento de login

### Frontend
- **HTML5**: Estrutura semântica
- **CSS3**: Estilização modular com Custom Properties
- **JavaScript ES6+**: Funcionalidades interativas
- **Font Awesome**: Ícones
- **Google Fonts**: Tipografia (Inter)

### Arquitetura
- **MVC Pattern**: Separação de responsabilidades
- **Modular CSS**: Arquitetura escalável de estilos
- **Component-Based JS**: Classes reutilizáveis
- **Progressive Enhancement**: Funciona sem JS

## 📱 Responsividade

### Breakpoints
- **Mobile**: < 768px
- **Tablet**: 768px - 1024px  
- **Desktop**: > 1024px

### Adaptações
- Layout flexível com CSS Grid/Flexbox
- Navegação móvel otimizada
- Modals responsivos
- Imagens e cards adaptáveis

## 🎯 Próximas Funcionalidades

### Dashboard
- Visão geral de tarefas
- Calendário integrado
- Gráficos de produtividade

### Gestão de Tarefas
- CRUD completo de tarefas
- Categorização
- Prioridades
- Status de progresso

### Planos de Estudo
- Cronogramas personalizados
- Metas e marcos
- Acompanhamento de progresso

## 🚀 Como Executar

### Pré-requisitos
- XAMPP (Apache + MySQL + PHP)
- Navegador moderno
- Conexão com internet (para fonts e ícones)

### Instalação
1. Clone/baixe o projeto para `c:/xampp/htdocs/`
2. Inicie o XAMPP (Apache + MySQL)
3. Importe o `database.sql` no phpMyAdmin
4. Acesse `http://localhost/ProjetoPraticodeDevOps_SistemadeTarefas/`

### Configuração do Banco
```sql
-- O arquivo database.sql contém:
CREATE DATABASE task_organizer;
USE task_organizer;

-- Tabela de usuários
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de tarefas (futura implementação)
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    due_date DATE,
    status ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

## 🎨 Guia de Estilo

### Cores
```css
:root {
  /* Cores Navy */
  --navy-darkest: #0f172a;
  --navy-dark: #1e293b; 
  --navy-medium: #334155;
  --navy-light: #475569;
  
  /* Cores Cyan */
  --cyan-bright: #00bcd4;
  --cyan-dark: #0891b2;
  --cyan-light: #67e8f9;
  
  /* Neutros */
  --text-primary: #f1f5f9;
  --text-secondary: #94a3b8;
  --surface: rgba(30, 41, 59, 0.8);
}
```

### Componentes
```css
/* Botão Primário */
.btn-primary {
  background: linear-gradient(135deg, var(--cyan-bright), var(--cyan-dark));
  color: white;
  transition: all 0.3s ease;
}

/* Modal */
.modal-content {
  background: linear-gradient(135deg, var(--navy-medium), var(--navy-darkest));
  backdrop-filter: blur(20px);
  border: 1px solid rgba(0, 188, 212, 0.2);
}
```

## 📄 Licença

Este é um projeto pessoal de estudo. Sinta-se livre para usar como referência ou contribuir com melhorias.

---

**Desenvolvido com 💙 usando tecnologias modernas e práticas de clean code**