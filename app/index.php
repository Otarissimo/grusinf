<?php
session_start();
require_once 'includes/conexao.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // ===========================================================
    //     VERSÃO VULNERÁVEL — ativa para demonstração do ataque
    //     Concatenação direta permite bypass com: ' OR '1'='1' --
    // ===========================================================
    //$sql = "SELECT * FROM usuarios WHERE email = '$email' AND senha = '$senha'";
    //$result = $conn->query($sql);
    //if ($result && $result->num_rows > 0) {
    //    $usuario = $result->fetch_assoc();
    //    $_SESSION['usuario'] = $usuario;
    //    header('Location: pages/dashboard.php');
    //    exit;
    //} else {
    //    $erro = "E-mail ou senha inválidos.";
    //}

    // ===========================================================
    //     VERSÃO CORRIGIDA — descomente este bloco e comente o
    //     bloco acima para demonstrar a defesa no vídeo
    // ===========================================================
     $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ? AND senha = ?");
     $stmt->bind_param("ss", $email, $senha);
     $stmt->execute();
     $result = $stmt->get_result();
     if ($result && $result->num_rows > 0) {
         $usuario = $result->fetch_assoc();
         $_SESSION['usuario'] = $usuario;
         header('Location: pages/dashboard.php');
         exit;
     } else {
         $erro = "E-mail ou senha inválidos.";
     }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login — Sistema CRUD</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login-wrap">
    <div class="login-box">
        <h2>🔐 Sistema CRUD</h2>
        <p class="subtitle">Faça login para continuar</p>

        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= $erro ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>E-mail</label>
                <input type="text" name="email" placeholder="seu@email.com" required>
            </div>
            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;margin-top:8px">
                Entrar
            </button>
        </form>

        <div style="margin-top:20px;padding:12px;background:#fff3cd;border-radius:6px;font-size:0.8rem;color:#856404;">
            <strong>⚠️ Aviso POC:</strong> Esta aplicação é <strong>intencionalmente vulnerável</strong> a SQL Injection para fins educacionais.
        </div>
    </div>
</div>
</body>
</html>
