<?php
/**
 * Sistema de Autenticação
 * Processa login e cadastro de usuários
 */

session_start();

// Configurações do banco de dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'todo_app');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Conectar ao banco de dados
 */
function getConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Erro de conexão: " . $e->getMessage());
    }
}

/**
 * Sanitizar dados de entrada
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Validar email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Definir mensagem flash
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Processar Login
 */
function processLogin($email, $password, $remember = false) {
    $pdo = getConnection();
    
    try {
        $stmt = $pdo->prepare("SELECT id, username, email, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            // Login bem-sucedido
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['username'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['logged_in'] = true;
            
            // Lembrar usuário se solicitado
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                setcookie('remember_token', $token, time() + (86400 * 30), '/'); // 30 dias
                
                // Salvar token no banco (seria ideal ter uma tabela separada para tokens)
                $stmt = $pdo->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
                $stmt->execute([$token, $user['id']]);
            }
            
            // Redirecionar para dashboard
            header('Location: dashboard.php');
            exit;
        } else {
            setFlash('danger', 'Email ou senha incorretos!');
            header('Location: index.php#auth');
            exit;
        }
    } catch (Exception $e) {
        setFlash('danger', 'Erro interno. Tente novamente.');
        header('Location: index.php#auth');
        exit;
    }
}

/**
 * Processar Cadastro
 */
function processRegister($username, $email, $password, $confirmPassword) {
    $pdo = getConnection();
    
    // Validações
    $errors = [];
    
    if (strlen($username) < 3) {
        $errors[] = 'Nome deve ter pelo menos 3 caracteres';
    }
    
    if (!validateEmail($email)) {
        $errors[] = 'Email inválido';
    }
    
    if (strlen($password) < 6) {
        $errors[] = 'Senha deve ter pelo menos 6 caracteres';
    }
    
    if ($password !== $confirmPassword) {
        $errors[] = 'Senhas não coincidem';
    }
    
    // Verificar se email já existe
    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Este email já está cadastrado';
        }
    } catch (Exception $e) {
        $errors[] = 'Erro ao verificar email';
    }
    
    if (!empty($errors)) {
        setFlash('danger', implode('<br>', $errors));
        header('Location: index.php#auth');
        exit;
    }
    
    // Criar usuário
    try {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $hashedPassword]);
        
        setFlash('success', 'Cadastro realizado com sucesso! Você já pode fazer login.');
        header('Location: index.php#auth');
        exit;
    } catch (Exception $e) {
        setFlash('danger', 'Erro ao criar conta. Tente novamente.');
        header('Location: index.php#auth');
        exit;
    }
}

// Processar requisições
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = sanitize($_POST['action'] ?? '');
    
    switch ($action) {
        case 'login':
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $remember = isset($_POST['remember']);
            
            if (empty($email) || empty($password)) {
                setFlash('danger', 'Por favor, preencha todos os campos');
                header('Location: index.php#auth');
                exit;
            }
            
            processLogin($email, $password, $remember);
            break;
            
        case 'register':
            $username = sanitize($_POST['username'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            
            if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
                setFlash('danger', 'Por favor, preencha todos os campos');
                header('Location: index.php#auth');
                exit;
            }
            
            processRegister($username, $email, $password, $confirmPassword);
            break;
            
        default:
            setFlash('danger', 'Ação inválida');
            header('Location: index.php');
            exit;
    }
} else {
    // Requisição GET - redirecionar para página inicial
    header('Location: index.php');
    exit;
}
?>