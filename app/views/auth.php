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
	<title>Login - TaskOrganizer</title>
    
	<!-- Google Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
	<!-- Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
	<!-- CSS específico para autenticação -->
	<link rel="stylesheet" href="../../public/css/authentication.css">
</head>
<body>
	<div class="auth-container">
		<!-- Header -->
		<header class="auth-header">
			<div class="container">
				<div class="auth-nav">
					<a href="../../index.php" class="logo-link">
						<div class="logo">
							<i class="fas fa-tasks logo-icon"></i>
							<h1 class="logo-text">TaskOrganizer</h1>
						</div>
					</a>
					<a href="../../index.php" class="btn-back">
						<i class="fas fa-arrow-left"></i>
						<span>Voltar ao Início</span>
					</a>
				</div>
			</div>
		</header>

		<!-- Login Form -->
		<main class="auth-main">
			<div class="container">
				<div class="auth-card">
					<div class="auth-card-header">
						<div class="auth-icon">
							<i class="fas fa-sign-in-alt"></i>
						</div>
						<h2 class="auth-title">Fazer Login</h2>
						<p class="auth-subtitle">Entre com suas credenciais para acessar sua conta</p>
					</div>

					<form id="loginForm" class="auth-form" action="../../app/controllers/UserController.php?action=login" method="POST">
						
						<!-- Email Field -->
						<div class="form-group">
							<label for="email" class="form-label">Email</label>
							<div class="form-input-group">
								<input type="email" id="email" name="email" class="form-input" placeholder="Digite seu email" required>
								<i class="fas fa-envelope form-icon"></i>
							</div>
						</div>

						<!-- Password Field -->
						<div class="form-group">
							<label for="password" class="form-label">Senha</label>
							<div class="form-input-group">
								<input type="password" id="password" name="password" class="form-input" placeholder="Digite sua senha" required>
								<i class="fas fa-lock form-icon"></i>
							</div>
						</div>

						<!-- Form Options -->
						<div class="form-options">
							<div class="form-checkbox">
								<input type="checkbox" id="remember" name="remember" value="1">
								<label for="remember">Lembrar-me</label>
							</div>
							<a href="#" class="form-link">Esqueceu a senha?</a>
						</div>

						<!-- Submit Button -->
						<button type="submit" class="btn btn-primary">
							<i class="fas fa-sign-in-alt"></i>
							Entrar
						</button>
					</form>

					<!-- Auth Footer -->
					<div class="auth-footer">
						<p class="auth-footer-text">Não tem uma conta?</p>
						<a href="register.php" class="auth-footer-link">
							<i class="fas fa-user-plus"></i>
							Criar conta gratuita
						</a>
					</div>
				</div>
			</div>
		</main>
	</div>

	<!-- JavaScript -->
	<script src="../../public/js/app.js"></script>
</body>
</html>