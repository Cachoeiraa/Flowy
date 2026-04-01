<?php
// admins/index.php
// Lista todos os usuários do sistema
require_once '../config.php';
require_once '../session.php';
checkAuth();

$result = $mysqli->query('SELECT id_admin, username FROM admins');
$admins = $result->fetch_all(MYSQLI_ASSOC);
$result->free();

include '../header.php';
?>

<h2>Usuários</h2>
<a href="create.php" class="btn btn-success mb-3">Novo Usuário</a>

<table class="table table-striped">
  <thead>
    <tr>
      <th>ID</th>
      <th>Usuário</th>
      <th>Ações</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($admins as $u): ?>
    <tr>
      <td><?= $u['id_admin'] ?></td>
      <td><?= $u['username'] ?></td>
      <td>
        <a href="edit.php?id=<?= $u['id_admin'] ?>" class="btn btn-sm btn-primary">Editar</a>
        <a href="delete.php?id=<?= $u['id_admin'] ?>" class="btn btn-sm btn-danger"
           onclick="return confirm('Excluir este usuário?')">Excluir</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include '../footer.php'; ?>
