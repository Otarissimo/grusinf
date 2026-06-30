<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: ../index.php'); exit; }
require_once '../includes/conexao.php';

$msg = '';

if (isset($_POST['acao']) && $_POST['acao'] === 'cadastrar') {
    $nome = $_POST['nome'];
    $desc = $_POST['descricao'];
    $preco = $_POST['preco'];
    $estoque = $_POST['estoque'];
    $sql = "INSERT INTO produtos (nome, descricao, preco, estoque) VALUES ('$nome','$desc','$preco','$estoque')";
    if ($conn->query($sql)) $msg = '<div class="alert alert-success">Produto cadastrado!</div>';
    else $msg = '<div class="alert alert-danger">Erro: '.$conn->error.'</div>';
}

if (isset($_GET['del'])) {
    $conn->query("DELETE FROM produtos WHERE id = ".$_GET['del']);
    header('Location: produtos.php'); exit;
}

$produtos = $conn->query("SELECT * FROM produtos ORDER BY id");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <h1>📦 Sistema CRUD</h1>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="usuarios.php">Usuários</a>
        <a href="buscar.php">Buscar</a>
        <a href="logout.php">Sair</a>
    </div>
</nav>
<div class="container">
    <?= $msg ?>
    <div class="card">
        <h2>📦 Cadastrar Produto</h2>
        <form method="POST">
            <input type="hidden" name="acao" value="cadastrar">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div class="form-group">
                    <label>Nome</label>
                    <input type="text" name="nome" required>
                </div>
                <div class="form-group">
                    <label>Preço (R$)</label>
                    <input type="number" step="0.01" name="preco" required>
                </div>
                <div class="form-group" style="grid-column:1/-1">
                    <label>Descrição</label>
                    <input type="text" name="descricao">
                </div>
                <div class="form-group">
                    <label>Estoque</label>
                    <input type="number" name="estoque" value="0">
                </div>
            </div>
            <button class="btn btn-primary">Cadastrar</button>
        </form>
    </div>

    <div class="card">
        <h2>Lista de Produtos</h2>
        <table>
            <thead>
                <tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Preço</th><th>Estoque</th><th>Ações</th></tr>
            </thead>
            <tbody>
            <?php while ($row = $produtos->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['nome']) ?></td>
                    <td><?= htmlspecialchars($row['descricao']) ?></td>
                    <td>R$ <?= number_format($row['preco'], 2, ',', '.') ?></td>
                    <td><?= $row['estoque'] ?></td>
                    <td>
                        <a href="?del=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Excluir?')">Excluir</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
