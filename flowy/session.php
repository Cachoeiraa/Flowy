<?php
// session.php
// Inicia sessão e fornece função de proteção de páginas

// Inicia a sessão PHP
session_start();

/**
 * checkAuth
 *   - $protected = true: exige que usuário esteja logado
 *   - se não estiver logado, redireciona para login.php
 */
function checkAuth($protected = true) {
    if ($protected && empty($_SESSION['admin'])) {
        header('Location: ../flowy/login.php');
        exit;
    }
}
