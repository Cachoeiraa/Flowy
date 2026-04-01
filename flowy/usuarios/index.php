<?php
// usuarios/index.php
// Lista todos os usuários cadastrados

require_once '../config.php';
require_once '../session.php';
checkAuth();

// Busca usuários (NUNCA buscar senha)
$result = $mysqli->query(
    'SELECT id_usuario, nome, cpf, telefone, email FROM usuarios'
);

$usuarios = $result->fetch_all(MYSQLI_ASSOC);
$result->free();

include '../header.php';
?>

<h2>Usuários</h2>

<a href="create.php" class="btn btn-success mb-3">
    Novo Usuário
</a>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>CPF</th>
            <th>Telefone</th>
            <th>Email</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($usuarios) === 0): ?>
            <tr>
                <td colspan="6" class="text-center">
                    Nenhum usuário cadastrado
                </td>
            </tr>
        <?php endif; ?>

        <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?= $u['id_usuario'] ?></td>
                <td><?= htmlspecialchars($u['nome']) ?></td>
                <td><?= htmlspecialchars($u['cpf']) ?></td>
                <td><?= htmlspecialchars($u['telefone']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td>
                    <a href="create.php?id=<?= $u['id_usuario'] ?>"
                       class="btn btn-sm btn-primary">
                        Editar
                    </a>

                    <a href="delete.php?id=<?= $u['id_usuario'] ?>"
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Deseja excluir este usuário?')">
                        Excluir
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include '../footer.php'; ?>
