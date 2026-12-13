<?php
require __DIR__ . '/../includes/auth.php';
exigir_login();

$pdo = db();
$estados = ['nova' => 'Nova', 'confirmada' => 'Confirmada', 'entregue' => 'Entregue', 'cancelada' => 'Cancelada'];
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valido()) {
    $id = (int)($_POST['id'] ?? 0);
    $estado = $_POST['estado'] ?? '';
    if ($id > 0 && isset($estados[$estado])) {
        $pdo->prepare('UPDATE encomendas SET estado = ? WHERE id = ?')->execute([$estado, $id]);
        $mensagem = 'Estado da encomenda n.º ' . $id . ' actualizado.';
    }
}

$encomendas = $pdo->query('SELECT * FROM encomendas ORDER BY id DESC LIMIT 100')->fetchAll();

$itensPorEncomenda = [];
if ($encomendas) {
    $ids = array_column($encomendas, 'id');
    $marcas = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM encomenda_itens WHERE encomenda_id IN ($marcas)");
    $stmt->execute($ids);
    foreach ($stmt->fetchAll() as $linha) {
        $itensPorEncomenda[$linha['encomenda_id']][] = $linha;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-MZ">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Encomendas — Painel</title>
  <link rel="stylesheet" href="estilo-admin.css">
</head>
<body>
<div class="barra"><div class="wrap">
  <strong>Capulana Style · Painel</strong>
  <nav>
    <a href="index.php">Produtos</a>
    <a href="encomendas.php">Encomendas</a>
    <a href="../index.html" target="_blank">Ver loja</a>
    <a href="logout.php">Sair</a>
  </nav>
</div></div>

<div class="wrap">
  <h1>Encomendas (<?= count($encomendas) ?>)</h1>
  <?php if ($mensagem): ?><p class="msg ok"><?= e($mensagem) ?></p><?php endif; ?>

  <div class="painel">
    <?php if (!$encomendas): ?>
      <p class="pequeno">Ainda não há encomendas.</p>
    <?php else: ?>
    <table>
      <thead><tr><th>N.º</th><th>Cliente</th><th>Itens</th><th>Total</th><th>Estado</th></tr></thead>
      <tbody>
      <?php foreach ($encomendas as $enc): ?>
        <tr>
          <td>#<?= (int)$enc['id'] ?><br><span class="pequeno"><?= e(date('d/m/Y H:i', strtotime($enc['criado_em']))) ?></span></td>
          <td>
            <?= e($enc['cliente_nome']) ?><br>
            <span class="pequeno"><?= e($enc['cliente_telefone']) ?><br><?= e($enc['bairro']) ?></span>
          </td>
          <td>
            <?php foreach ($itensPorEncomenda[$enc['id']] ?? [] as $it): ?>
              <?= (int)$it['quantidade'] ?>x <?= e($it['nome']) ?> <span class="pequeno">(<?= e($it['tamanho']) ?>)</span><br>
            <?php endforeach; ?>
          </td>
          <td><strong><?= e(formatar_mt($enc['total'])) ?></strong></td>
          <td>
            <form method="post" class="acoes">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$enc['id'] ?>">
              <select name="estado">
                <?php foreach ($estados as $valor => $rotulo): ?>
                  <option value="<?= $valor ?>" <?= $enc['estado'] === $valor ? 'selected' : '' ?>><?= $rotulo ?></option>
                <?php endforeach; ?>
              </select>
              <button type="submit">OK</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
