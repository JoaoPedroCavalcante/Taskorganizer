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
    <title>TaskOrganizer</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- CSS específico para homepage -->
    <link rel="stylesheet" href="../../public/css/homepage.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <i class="fas fa-check-square"></i>
                    TaskOrganizer
                </div>
                <div class="auth-buttons">
                    <a href="auth.php" class="btn btn-outline">
                        <i class="fas fa-sign-in-alt"></i>
                        Login
                    </a>
                    <a href="register.php" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i>
                        Cadastrar
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <div class="container">
            <div class="hero">
                <h1>TaskOrganizer</h1>
                <p>Organize suas tarefas de forma simples e eficiente</p>
                <div class="hero-buttons">
                    <a href="auth.php" class="btn btn-primary btn-large">
                        <i class="fas fa-sign-in-alt"></i>
                        Fazer Login
                    </a>
                    <a href="register.php" class="btn btn-outline btn-large">
                        <i class="fas fa-rocket"></i>
                        Começar Agora
                    </a>
                </div>
            </div>
        </div>
    </main>

    <!-- Features -->
    <section class="features">
        <div class="container">
            <div class="features-grid">
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h3>Gerenciar Tarefas</h3>
                    <p>Crie, organize e acompanhe suas tarefas diárias</p>
                </div>
                
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <h3>Controle de Tempo</h3>
                    <p>Planeje seu tempo e nunca perca prazos importantes</p>
                </div>
                
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Acompanhar Progresso</h3>
                    <p>Visualize seu progresso e mantenha-se motivado</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 TaskOrganizer. Todos os direitos reservados.</p>
        </div>
    </footer>

    <script>
        // Smooth scroll para links internos
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>
