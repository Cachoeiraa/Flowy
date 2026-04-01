<?php
// logout.php
// Destrói sessão e redireciona para login
require_once 'session.php';
session_destroy();
header('Location: ../flowy/login.php');
exit;
