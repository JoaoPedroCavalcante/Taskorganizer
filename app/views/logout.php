<?php
/**
 * Logout do sistema
 */

session_start();

// Limpar todas as variáveis de sessão
$_SESSION = [];

// Destruir o cookie de sessão se existir
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Remover cookie de "lembrar-me" se existir
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

// Destruir a sessão
session_destroy();

// Redirecionar para página inicial
header('Location: ../../index.php');
exit;
?>