<?php
require __DIR__ . '/../includes/auth.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        $erro = 'Pedido inválido. Tenta de novo.';
    } else {
        $usuario = trim((string)($_POST['usuario'] ?? ''));
        $senha   = (string)($_POST['senha'] ?? '');

        $stmt = db()->prepare('SELECT id, senha_hash FROM admins WHERE usuario = ?');
        $stmt->execute([$usuario]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($senha, $admin['senha_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            header('Location: index.php');
            exit;
        }
        $erro = 'Utilizador ou palavra-passe incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-MZ">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Entrar — Painel</title>
  <link rel="stylesheet" href="estilo-admin.css">
</head>
<body>
  <div class="login painel">
    <h1>Painel da loja</h1>
    <?php if ($erro): ?><p class="msg erro"><?= e($erro) ?></p><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <label>Utilizador <input type="text" name="usuario" required autofocus></label>
      <label>Palavra-passe <input type="password" name="senha" required></label>
      <button type="submit">Entrar</button>
    </form>
    <p class="pequeno" style="margin-top:12px"><a href="../index.html">← Voltar à loja</a></p>
  </div>
</body>
</html>
