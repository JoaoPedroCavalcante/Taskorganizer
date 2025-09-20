<?php
session_start();

// Se já estiver logado, redirecionar para dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Tarefas - Organize seu tempo</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- CSS Modular -->
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="main-container">
        <!-- Header -->
        <header class="app-header">
            <div class="container">
                <div class="header-content">
                    <div class="logo">
                        <i class="fas fa-tasks logo-icon"></i>
                        <h1 class="logo-text">TaskOrganizer</h1>
                    </div>
                    <p class="header-subtitle">Organize suas tarefas e maximize sua produtividade</p>
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container">
                <div class="hero-content">
                    <div class="hero-text">
                        <h1 class="hero-title">
                            Organize seu tempo,<br>
                            <span class="text-accent">alcance seus objetivos</span>
                        </h1>
                        <p class="hero-description">
                            Sistema completo para gerenciar suas tarefas, estudos e compromissos. 
                            Mantenha-se focado e produtivo com nossa plataforma intuitiva.
                        </p>
                    </div>
                    
                    <div class="hero-actions">
                        <button id="loginBtn" class="btn btn-primary btn-lg">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Fazer Login</span>
                        </button>
                        <button id="cadastroBtn" class="btn btn-outline btn-lg">
                            <i class="fas fa-user-plus"></i>
                            <span>Criar Conta</span>
                        </button>
                    </div>
                </div>

                <div class="hero-illustration">
                    <div class="floating-cards">
                        <div class="feature-card animate-float">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Agenda</span>
                        </div>
                        <div class="feature-card animate-float-delayed">
                            <i class="fas fa-bookmark"></i>
                            <span>Estudos</span>
                        </div>
                        <div class="feature-card animate-float-slow">
                            <i class="fas fa-check-circle"></i>
                            <span>Tarefas</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Por que escolher o TaskOrganizer?</h2>
                    <p class="section-subtitle">Funcionalidades poderosas para sua produtividade</p>
                </div>

                <div class="features-grid">
                    <div class="feature-item animate-on-scroll">
                        <div class="feature-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3 class="feature-title">Gestão de Tempo</h3>
                        <p class="feature-description">
                            Organize suas atividades por horário e data. Nunca mais perca um compromisso importante.
                        </p>
                    </div>

                    <div class="feature-item animate-on-scroll">
                        <div class="feature-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h3 class="feature-title">Planos de Estudo</h3>
                        <p class="feature-description">
                            Crie cronogramas de estudo personalizados e acompanhe seu progresso acadêmico.
                        </p>
                    </div>

                    <div class="feature-item animate-on-scroll">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="feature-title">Acompanhamento</h3>
                        <p class="feature-description">
                            Visualize sua produtividade com gráficos e relatórios detalhados.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal de Login -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">
                    <i class="fas fa-sign-in-alt"></i>
                    Fazer Login
                </h2>
                <span class="modal-close">&times;</span>
            </div>

            <form id="loginForm" class="form-container" action="auth.php" method="POST">
                <input type="hidden" name="action" value="login">
                
                <div class="form-group">
                    <label for="login-email" class="form-label">
                        <i class="fas fa-envelope"></i>
                        E-mail
                    </label>
                    <input 
                        type="email" 
                        id="login-email" 
                        name="email" 
                        class="form-input" 
                        placeholder="Digite seu e-mail"
                        required
                    >
                    <div class="form-error"></div>
                </div>

                <div class="form-group">
                    <label for="login-password" class="form-label">
                        <i class="fas fa-lock"></i>
                        Senha
                    </label>
                    <input 
                        type="password" 
                        id="login-password" 
                        name="password" 
                        class="form-input" 
                        placeholder="Digite sua senha"
                        required
                    >
                    <div class="form-error"></div>
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Entrar</span>
                </button>
            </form>

            <div class="modal-footer">
                <p class="auth-switch">
                    Não tem uma conta? 
                    <a href="#" id="switchToCadastro">Cadastre-se aqui</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Modal de Cadastro -->
    <div id="cadastroModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">
                    <i class="fas fa-user-plus"></i>
                    Criar Conta
                </h2>
                <span class="modal-close">&times;</span>
            </div>

            <form id="cadastroForm" class="form-container" action="auth.php" method="POST">
                <input type="hidden" name="action" value="register">
                
                <div class="form-group">
                    <label for="register-username" class="form-label">
                        <i class="fas fa-user"></i>
                        Nome de Usuário
                    </label>
                    <input 
                        type="text" 
                        id="register-username" 
                        name="username" 
                        class="form-input" 
                        placeholder="Digite seu nome de usuário"
                        required
                    >
                    <div class="form-error"></div>
                </div>

                <div class="form-group">
                    <label for="register-email" class="form-label">
                        <i class="fas fa-envelope"></i>
                        E-mail
                    </label>
                    <input 
                        type="email" 
                        id="register-email" 
                        name="email" 
                        class="form-input" 
                        placeholder="Digite seu e-mail"
                        required
                    >
                    <div class="form-error"></div>
                </div>

                <div class="form-group">
                    <label for="register-password" class="form-label">
                        <i class="fas fa-lock"></i>
                        Senha
                    </label>
                    <input 
                        type="password" 
                        id="register-password" 
                        name="password" 
                        class="form-input" 
                        placeholder="Digite sua senha (mín. 6 caracteres)"
                        required
                    >
                    <div class="form-error"></div>
                </div>

                <div class="form-group">
                    <label for="register-confirm-password" class="form-label">
                        <i class="fas fa-lock"></i>
                        Confirmar Senha
                    </label>
                    <input 
                        type="password" 
                        id="register-confirm-password" 
                        name="confirm_password" 
                        class="form-input" 
                        placeholder="Confirme sua senha"
                        required
                    >
                    <div class="form-error"></div>
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    <i class="fas fa-user-plus"></i>
                    <span>Criar Conta</span>
                </button>
            </form>

            <div class="modal-footer">
                <p class="auth-switch">
                    Já tem uma conta? 
                    <a href="#" id="switchToLogin">Faça login aqui</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Notification Container -->
    <div id="notificationContainer" class="notification-container"></div>

    <!-- JavaScript Modular -->
    <script src="public/js/utils.js"></script>
    <script src="public/js/components.js"></script>
    <script src="public/js/app.js"></script>
</body>
</html>