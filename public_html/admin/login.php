<?php
/**
 * LOGIN — Covil do Pai Hiago ⚜️
 * Login seguro em sessão PHP
 */
ini_set('session.save_path', __DIR__ . '/../data/sessions');
if (!is_dir(__DIR__ . '/../data/sessions')) mkdir(__DIR__ . '/../data/sessions', 0777, true);

session_start();

// Usuário e senha (criptografada)
$usuarioPermitido = 'covil';
$senhaHash = '$2y$10$CFXzIQc/rMG9rX6QanWrJuwBbIra/rfjaft1YI6ghSHmvucHD8lH6'; 
// Senha original: covil2025 (pode trocar)

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['usuario'] ?? '');
    $pass = trim($_POST['senha'] ?? '');

    if ($user === $usuarioPermitido && password_verify($pass, $senhaHash)) {
        $_SESSION['admin_logado'] = true;
        $_SESSION['LAST_ACTIVITY'] = time();
        header('Location: exportar-leads.php');
        exit;
    } else {
        $erro = 'Usuário ou senha inválidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login — Covil do Pai Hiago ⚜️</title>
    <style>
        body {
            background: radial-gradient(circle at center, #111 0%, #000 100%);
            font-family: 'Segoe UI', sans-serif;
            color: #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .login-box {
            background: #151515;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(245,197,66,0.2);
            width: 320px;
            text-align: center;
        }
        h1 {
            color: #f5c542;
            margin-bottom: 20px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 6px 0;
            border: 1px solid #333;
            border-radius: 6px;
            background: #111;
            color: #fff;
        }
        button {
            background: #f5c542;
            color: #000;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover { background: #ffdb70; }
        .erro { color: #ff6666; margin-top: 10px; }
    </style>
</head>
<body>

<div class="login-box">
    <h1>Covil do Pai Hiago ⚜️</h1>
    <form method="POST">
        <input type="text" name="usuario" placeholder="Usuário" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">Entrar</button>
        <?php if ($erro): ?>
            <p class="erro"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>
    </form>
</div>

</body>
</html>
