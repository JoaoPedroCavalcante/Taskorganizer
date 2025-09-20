<?php
/**
 * Configuração do banco de dados - TaskOrganizer
 */

// Configurações de conexão com MySQL
// Use 127.0.0.1 para forçar TCP (evita problemas com sockets em Windows)
define('DB_HOST', '127.0.0.1');
define('DB_PORT', 3306);
define('DB_NAME', 'taskorganizer');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Função para conectar ao banco de dados
 * @return PDO
 */
function getConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        // Tenta conectar usando a porta configurada e portas comuns (ajuda em ambientes XAMPP que usam 3307)
        $portsToTry = array_values(array_unique(array_filter([DB_PORT, 3306, 3307])));
        $lastException = null;

        foreach ($portsToTry as $port) {
            try {
                $dsn = "mysql:host=" . DB_HOST . ";port=" . $port . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
                ];

                $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
                // Se conectar com sucesso, atualizamos a constante DB_PORT para a porta que funcionou (apenas em memória)
                // Isso facilita mensagens e o comportamento subsequente durante a execução.
                define('DB_PORT_USED', $port);
                break;
            } catch (PDOException $e) {
                $lastException = $e;
                // tenta próxima porta
            }
        }

        if ($pdo === null) {
            $attempted = implode(',', $portsToTry);
            $msg = $lastException ? $lastException->getMessage() : 'Nenhuma tentativa de conexão foi bem-sucedida';
            die("Erro de conexão com o banco: " . $msg . " (host=" . DB_HOST . ", attempted_ports=" . $attempted . ")");
        }
    }
    
    return $pdo;
}

/**
 * Função para verificar se a conexão está funcionando
 * @return bool
 */
function testConnection() {
    try {
        $pdo = getConnection();
        $pdo->query("SELECT 1");
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>