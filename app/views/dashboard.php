<?php
/**
 * Dashboard do TaskOrganizer
 */

session_start();

// Verificar se usuário está logado
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: ../../index.php');
    exit;
}

// Obter nome do usuário
$userName = $_SESSION['user_name'] ?? 'Usuário';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TaskOrganizer</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Dashboard CSS -->
    <link href="../../public/css/dashboard.css" rel="stylesheet">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="../../index.php" class="logo">
                    <i class="fas fa-tasks logo-icon"></i>
                    <h1 class="logo-text">TaskOrganizer</h1>
                </a>
            </div>
            
            <nav class="nav">
                <div class="nav-item">
                    <a href="#" class="nav-link active">
                        <i class="fas fa-home"></i>
                        Dashboard
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-tasks"></i>
                        Minhas Tarefas
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-plus"></i>
                        Nova Tarefa
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-calendar"></i>
                        Calendário
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-chart-pie"></i>
                        Relatórios
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-cog"></i>
                        Configurações
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="dashboard-header">
                <h1 class="header-title">Dashboard</h1>
                <div class="header-actions">
                    <div class="user-menu">
                        <i class="fas fa-user"></i>
                        <span>Olá, <?php echo htmlspecialchars($userName); ?></span>
                    </div>
                    <a href="../controllers/UserController.php?action=logout" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i>
                        Sair
                    </a>
                </div>
            </header>

            <!-- Content Area -->
            <div class="content-area">
                <!-- Welcome Section -->
                <section class="welcome-section">
                    <div class="welcome-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h2 class="welcome-title">Bem-vindo ao TaskOrganizer</h2>
                    <p class="welcome-subtitle">
                        Gerencie suas tarefas de forma eficiente e organize sua produtividade. 
                        Comece criando sua primeira tarefa ou explorando as funcionalidades disponíveis.
                    </p>
                </section>

                <!-- Dashboard Cards -->
                <div class="dashboard-cards">
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <h3 class="card-title">Minhas Tarefas</h3>
                        <p class="card-description">
                            Visualize e gerencie todas as suas tarefas pendentes, em andamento e concluídas.
                        </p>
                    </div>

                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        <h3 class="card-title">Nova Tarefa</h3>
                        <p class="card-description">
                            Crie rapidamente uma nova tarefa com título, descrição e prazo de conclusão.
                        </p>
                    </div>

                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h3 class="card-title">Calendário</h3>
                        <p class="card-description">
                            Visualize suas tarefas organizadas por data e gerencie seus prazos.
                        </p>
                    </div>

                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="card-title">Produtividade</h3>
                        <p class="card-description">
                            Acompanhe seu progresso e veja estatísticas sobre suas atividades.
                        </p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
