<?php
// usuarios/delete.php
// Exclui um usuario com base no ID
require_once '../config.php';
require_once '../session.php';
checkAuth();

if (!empty($_GET['id'])) {
    $id = $_GET['id'];

    // Prepara DELETE
$stmt = $mysqli->prepare(
    'DELETE FROM usuarios WHERE id_usuario = ?'
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}

// Após excluir, retorna à lista
header('Location: index.php');
exit;
