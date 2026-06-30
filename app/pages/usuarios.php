<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: ../index.php'); exit; }
require_once '../includes/conexao.php';

$msg = '';

// CADASTRAR
if (isset($_POST['acao']) && $_POST['acao'] === 'cadastrar') {
    $nome  = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $perfil = $_POST['perfil'];
    // ⚠️ VULNERÁVEL
    $sql = "INSERT INTO usuarios (nome, email, senha, perfil) VALUES ('$nome','$email','$senha','$perfil')";
    if ($conn->query($sql)) $msg = '<div class="alert alert-success">Usuário cadastrado!</div>';
    else $msg = '<div class="alert alert-danger">Erro: '.$conn->error.'</div>';
}

// EXCLUIR
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    $conn->query("DELETE FROM usuarios WHERE id = $id");
    header('Location: usuarios.php');
    exit;
}

$usuarios = $conn->query("SELECT * FROM usuarios ORDER BY id");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Usuários</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <h1>📦 Sistema CRUD</h1>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="produtos.php">Produtos</a>
        <a href="buscar.php">Buscar</a>
        <a href="logout.php">Sair</a>
    </div>
</nav>
<div class="container">
    <?= $msg ?>

    <div class="card">
        <h2>👥 Cadastrar Usuário</h2>
        <form method="POST">
            <input type="hidden" name="acao" value="cadastrar">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div class="form-group">
                    <label>Nome</label>
                    <input type="text" name="nome" required>
                </div>
                <div class="form-group">
                    <label>E-mail</label>
                    <input type="text" name="email" required>
                </div>
                <div class="form-group">
                    <label>Senha</label>
                    <input type="text" name="senha" required>
                </div>
                <div class="form-group">
                    <label>Perfil</label>
                    <select name="perfil">
                        <option value="usuario">Usuário</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
            <button class="btn btn-primary">Cadastrar</button>
        </form>
    </div>

    <div class="card">
        <h2>Lista de Usuários</h2>
        <table>
            <thead>
                <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Senha</th><th>Perfil</th><th>Ações</th></tr>
            </thead>
            <tbody>
            <?php while ($row = $usuarios->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['nome']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><code><?= htmlspecialchars($row['senha']) ?></code></td>
                    <td><span class="badge badge-<?= $row['perfil'] ?>"><?= $row['perfil'] ?></span></td>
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
