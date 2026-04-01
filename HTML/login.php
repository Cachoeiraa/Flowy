<?php
session_start();
require_once __DIR__ . '../../flowy/config.php';

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if (empty($email) || empty($senha)) {
    echo "<script>alert('Preencha todos os campos'); history.back();</script>";
    exit;
}

$stmt = $mysqli->prepare("SELECT id_usuario, senha FROM usuarios WHERE email = ? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->bind_result($id_usuario, $senha_hash);
if (!$stmt->fetch()) {
    echo "<script>alert('Usuário não encontrado'); history.back();</script>";
    exit;
}
$stmt->close();

if (!password_verify($senha, $senha_hash)) {
    echo "<script>alert('Senha incorreta'); history.back();</script>";
    exit;
}

// Login OK
$_SESSION['usuario_id'] = $id_usuario;
header('Location: video.html');
exit;
?>
