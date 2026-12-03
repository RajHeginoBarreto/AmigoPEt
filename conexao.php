<?php
// conexao.php — abre a conexão com o PostgreSQL.

require __DIR__ . '/config.php';

$dsn = "pgsql:host=$host;port=$porta;dbname=$banco";

try {
    $pdo = new PDO($dsn, $usuario, $senha, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $erro) {
    error_log('Erro de conexão: ' . $erro->getMessage());
    http_response_code(500);
    exit('Não foi possível conectar ao banco de dados.');
}