<?php
require_once '../config.php';
require_once '../session.php';
checkAuth();

$id = $_GET['id'] ?? null;

$usuario = [
    'nome' => '',
    'cpf' => '',
    'telefone' => '',
    'email' => ''
];

if ($id) {
    $stmt = $mysqli->prepare(
        'SELECT nome, cpf, telefone, email FROM usuarios WHERE id_usuario=?'
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($nome, $cpf, $telefone, $email);
    $stmt->fetch();
    $usuario = compact('nome','cpf','telefone','email');
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = $_POST['nome'];
    $cpf      = $_POST['cpf'];
    $telefone = $_POST['telefone'];
    $email    = $_POST['email'];
    $senha    = $_POST['senha'] ?? null;

    if ($id) {
        if (!empty($senha)) {
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $mysqli->prepare(
                'UPDATE usuarios SET nome=?, cpf=?, telefone=?, email=?, senha=? WHERE id_usuario=?'
            );
            $stmt->bind_param('sssssi', $nome, $cpf, $telefone, $email, $senha_hash, $id);
        } else {
            $stmt = $mysqli->prepare(
                'UPDATE usuarios SET nome=?, cpf=?, telefone=?, email=? WHERE id_usuario=?'
            );
            $stmt->bind_param('ssssi', $nome, $cpf, $telefone, $email, $id);
        }
    } else {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare(
            'INSERT INTO usuarios (nome, cpf, telefone, email, senha) VALUES (?,?,?,?,?)'
        );
        $stmt->bind_param('sssss', $nome, $cpf, $telefone, $email, $senha_hash);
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
    <label>Nome</label>
    <input type="text" name="nome" class="form-control" required value="<?= htmlspecialchars($usuario['nome']) ?>">
  </div>

  <div class="mb-3">
    <label>CPF</label>
    <input type="text" name="cpf" class="form-control" required value="<?= htmlspecialchars($usuario['cpf']) ?>">
  </div>

  <div class="mb-3">
    <label>Telefone</label>
    <input type="text" name="telefone" class="form-control" required value="<?= htmlspecialchars($usuario['telefone']) ?>">
  </div>

  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($usuario['email']) ?>">
  </div>

  <div class="mb-3">
    <label>Senha <?= $id ? '(deixe em branco para manter)' : '' ?></label>
    <input type="password" name="senha" class="form-control" <?= $id ? '' : 'required' ?>>
  </div>

  <button class="btn btn-primary">Salvar</button>
</form>

<?php include '../footer.php'; ?>
