<?php
/**
 * Dashboard do Sistema de Tarefas
 */

session_start();

// Verificar se usuário está logado
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// Obter mensagem flash se houver
$flash = null;
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Tarefas</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 2px 0;
            transition: all 0.3s ease;
        }
        
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
        }
        
        .main-content {
            background: #f8f9fa;
            min-height: 100vh;
        }
        
        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 15px;
        }
        
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 p-0">
                <div class="sidebar p-3">
                    <div class="text-center mb-4">
                        <i class="fas fa-tasks text-white fa-2x mb-2"></i>
                        <h5 class="text-white mb-0">Sistema de Tarefas</h5>
                        <small class="text-white-50">v1.0.0</small>
                    </div>
                    
                    <hr class="text-white-50">
                    
                    <div class="mb-3">
                        <small class="text-white-50 text-uppercase fw-bold">Menu Principal</small>
                    </div>
                    
                    <nav class="nav flex-column">
                        <a class="nav-link active" href="#dashboard">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                        <a class="nav-link" href="#tasks">
                            <i class="fas fa-tasks me-2"></i>Tarefas
                        </a>
                        <a class="nav-link" href="#new-task">
                            <i class="fas fa-plus me-2"></i>Nova Tarefa
                        </a>
                        <a class="nav-link" href="#reports">
                            <i class="fas fa-chart-bar me-2"></i>Relatórios
                        </a>
                    </nav>
                    
                    <hr class="text-white-50 mt-4">
                    
                    <div class="mb-3">
                        <small class="text-white-50 text-uppercase fw-bold">Conta</small>
                    </div>
                    
                    <nav class="nav flex-column">
                        <a class="nav-link" href="#profile">
                            <i class="fas fa-user me-2"></i>Meu Perfil
                        </a>
                        <a class="nav-link" href="#settings">
                            <i class="fas fa-cog me-2"></i>Configurações
                        </a>
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>Sair
                        </a>
                    </nav>
                    
                    <div class="mt-auto pt-4">
                        <div class="card bg-transparent border-light">
                            <div class="card-body text-center p-2">
                                <small class="text-white-50">Logado como:</small>
                                <div class="text-white fw-bold"><?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
                                <small class="text-white-50"><?php echo htmlspecialchars($_SESSION['user_email']); ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="p-4">
                    <!-- Flash Messages -->
                    <?php if ($flash): ?>
                        <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                            <?php echo $flash['message']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Welcome Card -->
                    <div class="welcome-card card mb-4">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h2 class="mb-1">Bem-vindo de volta, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋</h2>
                                    <p class="mb-0 text-white-50">Aqui está um resumo das suas atividades hoje.</p>
                                </div>
                                <div class="col-auto">
                                    <div class="text-end">
                                        <div class="h4 mb-0"><?php echo date('d/m/Y'); ?></div>
                                        <small class="text-white-50"><?php echo date('H:i'); ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Stats Cards -->
                    <div class="row g-4 mb-4">
                        <div class="col-sm-6 col-xl-3">
                            <div class="stat-card card bg-primary text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="fs-2 fw-bold">12</div>
                                            <div>Tarefas Pendentes</div>
                                        </div>
                                        <i class="fas fa-clock fa-2x opacity-75"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-sm-6 col-xl-3">
                            <div class="stat-card card bg-info text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="fs-2 fw-bold">5</div>
                                            <div>Em Progresso</div>
                                        </div>
                                        <i class="fas fa-play-circle fa-2x opacity-75"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-sm-6 col-xl-3">
                            <div class="stat-card card bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="fs-2 fw-bold">28</div>
                                            <div>Concluídas</div>
                                        </div>
                                        <i class="fas fa-check-circle fa-2x opacity-75"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-sm-6 col-xl-3">
                            <div class="stat-card card bg-warning text-dark">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="fs-2 fw-bold">3</div>
                                            <div>Vencendo Hoje</div>
                                        </div>
                                        <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-bolt me-2"></i>Ações Rápidas
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-sm-6 col-md-3">
                                    <button class="btn btn-outline-primary w-100">
                                        <i class="fas fa-plus-circle me-2"></i>Nova Tarefa
                                    </button>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <button class="btn btn-outline-success w-100">
                                        <i class="fas fa-list me-2"></i>Ver Todas
                                    </button>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <button class="btn btn-outline-info w-100">
                                        <i class="fas fa-filter me-2"></i>Filtrar
                                    </button>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <button class="btn btn-outline-warning w-100">
                                        <i class="fas fa-download me-2"></i>Exportar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Tasks Preview -->
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-history me-2"></i>Tarefas Recentes
                            </h5>
                            <a href="#" class="btn btn-sm btn-outline-primary">Ver Todas</a>
                        </div>
                        <div class="card-body">
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-tasks fa-3x mb-3 opacity-50"></i>
                                <h5>Sistema em Desenvolvimento</h5>
                                <p>As funcionalidades de CRUD das tarefas serão implementadas na próxima etapa.</p>
                                <small class="text-muted">
                                    Este é um projeto portfolio para demonstração de habilidades DevOps:<br>
                                    PHP + MySQL + Docker + GitHub Actions + AWS
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Simular navegação por abas
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remover classe active de todos os links
                document.querySelectorAll('.sidebar .nav-link').forEach(l => l.classList.remove('active'));
                
                // Adicionar classe active ao link clicado
                this.classList.add('active');
                
                // Simular mudança de conteúdo (para demonstração)
                const section = this.getAttribute('href').substring(1);
                console.log('Navegando para:', section);
            });
        });
    </script>
</body>
</html>