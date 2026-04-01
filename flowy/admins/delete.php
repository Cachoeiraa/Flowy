<?php
// admins/delete.php
// Exclui um usuário do sistema
require_once '../config.php';
require_once '../session.php';
checkAuth();

if (!empty($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $mysqli->prepare(
        'DELETE FROM admins WHERE id_admin = ?'
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}

header('Location: index.php');
exit;
