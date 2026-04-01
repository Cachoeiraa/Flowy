<?php
// admins/create.php e admins/edit.php
// Formulário para criar ou editar usuário
require_once '../config.php';
require_once '../session.php';
checkAuth();

$id = $_GET['id'] ?? null;
$user = ['username' => '', 'password' => ''];

// Se for edição, busca username existente (sem trazer senha)
if ($id) {
    $stmt = $mysqli->prepare(
        'SELECT username FROM admins WHERE id_admin = ?'
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($username);
    $stmt->fetch();
    $user['username'] = $username;
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = !empty($_POST['password'])
        ? password_hash($_POST['password'], PASSWORD_DEFAULT)
        : null;

    if ($id) {
        // Atualiza usuário e, se senha foi preenchida, atualiza hash
        if ($password) {
            $stmt = $mysqli->prepare(
                'UPDATE admins SET username = ?, password = ? WHERE id_admin = ?'
            );
            $stmt->bind_param('ssi', $username, $password, $id);
        } else {
            $stmt = $mysqli->prepare(
                'UPDATE admins SET username = ? WHERE id_admin = ?'
            );
            $stmt->bind_param('si', $username, $id);
        }
    } else {
        // Insere novo usuário
        $stmt = $mysqli->prepare(
            'INSERT INTO admins (username, password) VALUES (?,?)'
        );
        $stmt->bind_param('ss', $username, $password);
    }

    $stmt->execute();
    $stmt->close();
    header('Location: index.php');
    exit;
}

include '../header.php';
?>

<h2><?= $id ? 'Editar' : 'Novo' ?> Usuário</h2>

<form method="POST">
  <div class="mb-3">
    <label class="form-label">Usuário</label>
    <input type="text" name="username" class="form-control"
           value="<?= htmlspecialchars($user['username']) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Senha</label>
    <input type="password" name="password" class="form-control" <?= $id ? '' : 'required' ?>>
    <?php if ($id): ?>
      <small class="form-text text-muted">
        Deixe em branco para manter a senha atual.
      </small>
    <?php endif; ?>
  </div>

  <button class="btn btn-primary"><?= $id ? 'Atualizar' : 'Criar' ?></button>
</form>

<?php include '../footer.php'; ?>
