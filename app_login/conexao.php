<?php
/*
 * Arquivo de conexão com o banco de dados (usando PDO)
 */

$host = 'localhost'; // Servidor (geralmente localhost)
$db   = 'teste';     // Nome do banco de dados que você criou
$user = 'root';      // Usuário do banco de dados (padrão do XAMPP/WAMP)
$pass = '';          // Senha do banco de dados (padrão do XAMPP/WAMP)
$charset = 'utf8mb4';

// DSN (Data Source Name)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Opções do PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     // Cria a instância do PDO
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // Em caso de erro, exibe a mensagem
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
