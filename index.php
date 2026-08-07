<?php
require_once __DIR__ . '/autoload.php';

// Instanciamento das classes
$session = new Session();
$user = new User();

$error = '';
$success = '';

// Lógica de Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $session->destroy();
    header('Location: index.php');
    exit;
}

// Lógica de Login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputUser = $_POST['username'] ?? '';
    $inputPass = $_POST['password'] ?? '';

    if ($user->authenticate($inputUser, $inputPass)) {
        $session->set('user', [
            'username' => $user->getUsername(),
            'role'     => $user->getRole()
        ]);
        $success = "Login realizado com sucesso!";
    } else {
        $error = "Usuário ou senha inválidos. (Tente: admin / 123456)";
    }
}

$loggedUser = $session->get('user');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Login - POO & Autoload</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 450px; }
        h2 { margin-top: 0; color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #666; }
        input[type="text"], input[type="password"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #007bff; border: none; color: white; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #0056b3; }
        .msg-error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .msg-success { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .debug-box { background: #272822; color: #f8f8f2; padding: 15px; border-radius: 6px; font-family: monospace; font-size: 12px; margin-top: 20px; overflow-x: auto; }
        a { color: #dc3545; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <?php if ($loggedUser): ?>
        <h2>Bem-vindo, <?= htmlspecialchars($loggedUser['username']) ?>!</h2>
        <p><strong>Cargo:</strong> <?= htmlspecialchars($loggedUser['role']) ?></p>
        <p><a href="index.php?action=logout">Sair</a></p>
    <?php else: ?>
        <h2>Login</h2>
        
        <?php if ($error): ?>
            <div class="msg-error"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="msg-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <div class="form-group">
                <label for="username">Usuário</label>
                <input type="text" id="username" name="username" required placeholder="admin">
            </div>
            <div class="form-group">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" required placeholder="123456">
            </div>
            <button type="submit">Entrar</button>
        </form>
    <?php endif; ?>

    <!-- Informações sobre as Instâncias ativas na memória -->
    <div class="debug-box">
        <strong>Informações das Instâncias (POO):</strong>
        <hr style="border-color: #444;">
        <div><strong>Instância $user:</strong></div>
        <div>Classe: <?= get_class($user) ?></div>
        <div>Hash do Objeto ID: #<?= spl_object_id($user) ?></div>
        <pre><?php var_dump($user); ?></pre>
        
        <hr style="border-color: #444;">
        <div><strong>Instância $session:</strong></div>
        <div>Classe: <?= get_class($session) ?></div>
        <div>Hash do Objeto ID: #<?= spl_object_id($session) ?></div>
        <pre><?php var_dump($session); ?></pre>
    </div>
</div>

</body>
</html>