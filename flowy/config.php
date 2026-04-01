<?php
// config.php
// Configurações de conexão com o MySQL usando MySQLi

// Dados de acesso
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'flowy';

// Cria a conexão MySQLi em modo orientado a objetos
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// Verifica se houve erro na conexão
if ($mysqli->connect_error) {
    // Em caso de falha, interrompe o script e exibe mensagem
    die('Falha na conexão: (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}

// Define charset para evitar problemas com acentuação
$mysqli->set_charset('utf8mb4');
