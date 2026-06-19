<?php

define('DB_HOST',   'localhost');      
define('DB_NOME',   'sistema_epi_2'); 
define('DB_USUARIO','root');
define('DB_SENHA',  '');
define('DB_CHARSET','utf8mb4');

// Removido o parâmetro de porta (o PDO usa a 3306 automaticamente)
$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=%s',
    DB_HOST,
    DB_NOME,
    DB_CHARSET
);

$opcoes = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, DB_USUARIO, DB_SENHA, $opcoes);
} catch (PDOException $e) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(503);
    echo json_encode(['erro' => true, 'mensagem' => 'Serviço temporariamente indisponível.']);
    exit;
}