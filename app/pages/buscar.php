<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: ../index.php'); exit; }
require_once '../includes/conexao.php';

$resultados = [];
$sql_exibido = '';
$busca = '';

if (isset($_GET['q']) && $_GET['q'] !== '') {
    $busca = $_GET['q'];

    // ===========================================================
    //     VERSÃO VULNERÁVEL — ativa para demonstração do ataque
    //     Concatenação direta sem sanitização da entrada
    // ===========================================================
    //$sql_exibido = "SELECT * FROM produtos WHERE nome LIKE '%$busca%'";
    //$result = $conn->query($sql_exibido);
    //if ($result) {
    //    while ($row = $result->fetch_assoc()) {
    //        $resultados[] = $row;
    //    }
    //}

    // ===========================================================
    //     VERSÃO CORRIGIDA — descomente este bloco e comente o
    //     bloco acima para demonstrar a defesa no vídeo
    // ===========================================================
     $termo = "%$busca%";
     $sql_exibido = "SELECT * FROM produtos WHERE nome LIKE ?";
     $stmt = $conn->prepare($sql_exibido);
     $stmt->bind_param("s", $termo);
     $stmt->execute();
     $result = $stmt->get_result();
     if ($result) {
         while ($row = $result->fetch_assoc()) {
             $resultados[] = $row;
         }
     }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Buscar Produtos</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <h1>📦 Sistema CRUD</h1>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="usuarios.php">Usuários</a>
        <a href="produtos.php">Produtos</a>
        <a href="logout.php">Sair</a>
    </div>
</nav>
<div class="container">
    <div class="card">
        <h2>🔍 Buscar Produto
            <span class="vuln-label">VULNERÁVEL</span>
        </h2>

        <form method="GET">
            <div style="display:flex;gap:10px">
                <div class="form-group" style="flex:1;margin:0">
                    <input type="text" name="q" value="<?= htmlspecialchars($busca) ?>"
                           placeholder="Digite o nome do produto...">
                </div>
                <button class="btn btn-primary">Buscar</button>
            </div>
        </form>

        <?php if ($sql_exibido): ?>
        <div style="margin-top:16px">
            <strong style="font-size:.85rem;color:#888">SQL executado:</strong>
            <div class="code-box"><?= htmlspecialchars($sql_exibido) ?></div>
        </div>
        <?php endif; ?>
    </div>

    <?php if ($busca !== ''): ?>
    <div class="card">
        <h2>Resultados (<?= count($resultados) ?>)</h2>
        <?php if (empty($resultados)): ?>
            <p style="color:#888">Nenhum produto encontrado.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Preço</th><th>Estoque</th></tr>
            </thead>
            <tbody>
            <?php foreach ($resultados as $row): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['nome']) ?></td>
                    <td><?= htmlspecialchars($row['descricao']) ?></td>
                    <td>R$ <?= number_format($row['preco'], 2, ',', '.') ?></td>
                    <td><?= $row['estoque'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <div class="card" style="border-left:4px solid #ffc107">
        <h2>💡 Payloads para testar SQL Injection aqui</h2>
        <table>
            <thead><tr><th>Payload</th><th>Efeito</th></tr></thead>
            <tbody>
                <tr>
                    <td><code>%' OR '1'='1' -- </code></td>
                    <td>Lista todos os produtos</td>
                </tr>
                <tr>
                    <td><code>%' UNION SELECT id,nome,email,senha,perfil,criado_em FROM usuarios -- </code></td>
                    <td>⚠️ Extrai tabela de usuários</td>
                </tr>
                <tr>
                    <td><code>%' AND 1=2 UNION SELECT 1,2,3,4,5,6 -- </code></td>
                    <td>Identifica número de colunas</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
