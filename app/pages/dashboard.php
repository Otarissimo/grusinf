<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../index.php');
    exit;
}
$u = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <h1>📦 Sistema CRUD</h1>
    <div>
        <span style="font-size:.9rem">Olá, <strong><?= htmlspecialchars($u['nome']) ?></strong>
            <span class="badge <?= $u['perfil'] === 'admin' ? 'badge-admin' : 'badge-usuario' ?>">
                <?= $u['perfil'] ?>
            </span>
        </span>
        <a href="usuarios.php">Usuários</a>
        <a href="produtos.php">Produtos</a>
        <a href="buscar.php">Buscar</a>
        <a href="logout.php">Sair</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2>Bem-vindo ao painel!</h2>
        <p style="color:#555;margin-bottom:20px">
            Você está logado como <strong><?= htmlspecialchars($u['email']) ?></strong>.
        </p>

        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px">
            <a href="usuarios.php" style="text-decoration:none">
                <div style="background:#f0f4ff;border-radius:8px;padding:20px;text-align:center">
                    <div style="font-size:2rem">👥</div>
                    <div style="font-weight:700;margin-top:8px;color:#1a1a2e">Usuários</div>
                </div>
            </a>
            <a href="produtos.php" style="text-decoration:none">
                <div style="background:#f0fff4;border-radius:8px;padding:20px;text-align:center">
                    <div style="font-size:2rem">📦</div>
                    <div style="font-weight:700;margin-top:8px;color:#1a1a2e">Produtos</div>
                </div>
            </a>
            <a href="buscar.php" style="text-decoration:none">
                <div style="background:#fff8f0;border-radius:8px;padding:20px;text-align:center">
                    <div style="font-size:2rem">🔍</div>
                    <div style="font-weight:700;margin-top:8px;color:#1a1a2e">Buscar</div>
                </div>
            </a>
        </div>
    </div>

    <div class="card" style="border-left:4px solid #e63946">
        <h2>⚠️ Vulnerabilidades presentes neste sistema</h2>
        <ul style="margin-top:12px;padding-left:20px;line-height:2">
            <li><strong>Login (index.php)</strong> — SQL Injection no campo de e-mail e senha</li>
            <li><strong>Busca (buscar.php)</strong> — SQL Injection no campo de pesquisa</li>
        </ul>
        <div style="margin-top:14px;font-size:0.85rem;color:#888">
            Esta aplicação é intencionalmente vulnerável para fins de demonstração educacional (POC — OWASP A05:2025).
        </div>
    </div>
</div>
</body>
</html>
