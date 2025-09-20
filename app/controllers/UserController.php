<?php
require_once __DIR__ . '/BaseController.php';

class UserController extends BaseController
{
    public function register(array $data)
    {
        // Validações básicas
        $first = trim($data['first_name'] ?? '');
        $last = trim($data['last_name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if (!$first || !$last || !$email || !$password) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Preencha todos os campos obrigatórios.'];
            header('Location: ../../index.php#auth');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Email inválido.'];
            header('Location: ../../index.php#auth');
            exit;
        }

        // Verifica existência
        $stmt = $this->db->prepare('SELECT id FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Email já cadastrado.'];
            header('Location: ../../index.php#auth');
            exit;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $insert = $this->db->prepare('INSERT INTO usuarios (nome, sobrenome, email, senha) VALUES (:nome, :sobrenome, :email, :senha)');
        $insert->execute([
            ':nome' => $first,
            ':sobrenome' => $last,
            ':email' => $email,
            ':senha' => $hash
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Cadastro realizado com sucesso! Faça login.'];
        header('Location: ../../index.php#auth');
        exit;
    }

    public function login(array $data)
    {
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if (!$email || !$password) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Preencha email e senha.'];
            header('Location: ../../index.php#auth');
            exit;
        }

        $stmt = $this->db->prepare('SELECT id, nome, sobrenome, senha FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['senha'])) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Credenciais inválidas.'];
            header('Location: ../../index.php#auth');
            exit;
        }

        // Login bem-sucedido
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nome'];
        $_SESSION['logged_in'] = true;

        // Atualiza último login
        $upd = $this->db->prepare('UPDATE usuarios SET ultimo_login = NOW() WHERE id = :id');
        $upd->execute([':id' => $user['id']]);

        header('Location: ../../app/views/dashboard.php');
        exit;
    }

    public function logout()
    {
        // Limpar sessão
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'], $params['secure'], $params['httponly']
            );
        }
        session_destroy();
        header('Location: ../../index.php');
        exit;
    }
}

// Dispatcher simples quando chamado diretamente
if (php_sapi_name() !== 'cli' && basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    session_start();
    $controller = new UserController();
    $action = $_REQUEST['action'] ?? '';
    if ($action === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller->register($_POST);
    } elseif ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller->login($_POST);
    } elseif ($action === 'logout') {
        $controller->logout();
    } else {
        header('HTTP/1.1 400 Bad Request');
        echo 'Ação inválida.';
    }
}

?>