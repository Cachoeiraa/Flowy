<?php
// login.php
// Formulário de login e validação de usuário
require_once 'config.php';
require_once 'session.php';

// Se o usuário já estiver logado, não protege esta página
checkAuth(false);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Captura dados do formulário
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepara SELECT para evitar SQL Injection
    $stmt = $mysqli->prepare(
        'SELECT password FROM admins WHERE username = ?'
    );
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->store_result();

    // Verifica se encontrou o usuário
    if ($stmt->num_rows === 1) {
        // Obtém hash da senha armazenada
        $stmt->bind_result($hash);
        $stmt->fetch();

        // Compara senha enviada com hash
        if (password_verify($password, $hash)) {
            // Grava usuário na sessão e redireciona
            $_SESSION['admin'] = $username;
            header('Location: ../flowy/usuarios/index.php');
            exit;
        } else {
            $error = 'Senha incorreta';
        }
    } else {
        $error = 'Usuário não encontrado';
    }

    $stmt->close();
}

include 'header.php';
?>

<h2>Login</h2>
<?php if ($error): ?>
  <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
  <div class="mb-3">
    <label class="form-label">Admin</label>
    <input type="text" name="username" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Senha</label>
    <input type="password" name="password" class="form-control" required>
  </div>

  <button class="btn btn-primary">Entrar</button>
</form>

<?php include 'footer.php'; ?>
