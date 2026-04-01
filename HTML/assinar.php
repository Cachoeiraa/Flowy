<?php
require_once __DIR__ . '../../flowy/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: assinar.html');
    exit;
}

$nome     = trim($_POST['nome'] ?? '');
$cpf      = trim($_POST['cpf'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$email    = trim($_POST['email'] ?? '');
$senha    = $_POST['senha'] ?? '';

// Validações básicas
if (!$nome || !$cpf || !$telefone || !$email || !$senha) {
    echo "<script>alert('Preencha todos os campos'); history.back();</script>";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Email inválido'); history.back();</script>";
    exit;
}

if (strlen($senha) < 6) {
    echo "<script>alert('A senha deve ter no mínimo 6 caracteres'); history.back();</script>";
    exit;
}

// Verifica se email já existe
$stmt = $mysqli->prepare(
    "SELECT id_usuario FROM usuarios WHERE email = ? LIMIT 1"
);
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "<script>alert('Este email já está cadastrado'); history.back();</script>";
    exit;
}
$stmt->close();

// Criptografa senha
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

// Insere usuário
$stmt = $mysqli->prepare(
    "INSERT INTO usuarios (nome, cpf, telefone, email, senha)
     VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param(
    "sssss",
    $nome,
    $cpf,
    $telefone,
    $email,
    $senha_hash
);

if (!$stmt->execute()) {
    echo "<script>alert('Erro ao cadastrar. Tente novamente.'); history.back();</script>";
    exit;
}

$usuario_id = $stmt->insert_id;
$stmt->close();

// Login automático
session_start();
$_SESSION['usuario_id'] = $usuario_id;

// Redireciona para pagamento
header("Location: pagar.html");
exit;
