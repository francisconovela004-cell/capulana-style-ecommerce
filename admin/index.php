<?php
require __DIR__ . '/../includes/auth.php';
exigir_login();

$pdo = db();
$mensagem = '';
$erro = '';
$categorias = ['mulher' => 'Mulher', 'homem' => 'Homem', 'crianca' => 'Criança', 'acessorios' => 'Acessórios'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        $erro = 'Pedido inválido.';
    } else {
        $acao = $_POST['acao'] ?? '';
        $id = (int)($_POST['id'] ?? 0);

        if ($acao === 'guardar') {
            $nome = trim((string)($_POST['nome'] ?? ''));
            $cat = $_POST['categoria'] ?? '';
            $preco = (float)str_replace(',', '.', (string)($_POST['preco'] ?? '0'));
            $desc = trim((string)($_POST['descricao'] ?? ''));
            $tamanhos = trim((string)($_POST['tamanhos'] ?? '')) ?: 'Único';
            $imagem = trim((string)($_POST['imagem'] ?? '')) ?: null;

            if ($nome === '' || !isset($categorias[$cat]) || $preco <= 0) {
                $erro = 'Preenche o nome, a categoria e um preço válido.';
            } elseif ($imagem !== null && !preg_match('#^(https?://|img/)#i', $imagem)) {
                $erro = 'A imagem deve ser um link (https://...) ou um caminho que começa por img/.';
            } else {
                if ($id > 0) {
                    $pdo->prepare('UPDATE produtos SET nome=?, categoria=?, preco=?, descricao=?, tamanhos=?, imagem=? WHERE id=?')
                        ->execute([$nome, $cat, $preco, $desc, $tamanhos, $imagem, $id]);
                    $mensagem = 'Produto actualizado.';
                } else {
                    $pdo->prepare('INSERT INTO produtos (nome, categoria, preco, descricao, tamanhos, imagem) VALUES (?,?,?,?,?,?)')
                        ->execute([$nome, $cat, $preco, $desc, $tamanhos, $imagem]);
                    $mensagem = 'Produto adicionado.';
                }
            }
        } elseif ($acao === 'alternar' && $id > 0) {
            $pdo->prepare('UPDATE produtos SET ativo = 1 - ativo WHERE id = ?')->execute([$id]);
            $mensagem = 'Visibilidade alterada.';
        } elseif ($acao === 'apagar' && $id > 0) {
            $pdo->prepare('DELETE FROM produtos WHERE id = ?')->execute([$id]);
            $mensagem = 'Produto apagado.';
        }
    }
}

$editar = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare('SELECT * FROM produtos WHERE id = ?');
    $stmt->execute([(int)$_GET['editar']]);
    $editar = $stmt->fetch() ?: null;
}

$produtos = $pdo->query('SELECT * FROM produtos ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-MZ">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Produtos — Painel</title>
  <link rel="stylesheet" href="estilo-admin.css">
</head>
<body>
<div class="barra"><div class="wrap">
  <strong>JIGGYFASHION · Admin</strong>
  <nav>
    <a href="index.php">Produtos</a>
    <a href="encomendas.php">Encomendas</a>
    <a href="../index.html" target="_blank">Ver loja</a>
    <a href="logout.php">Sair</a>
  </nav>
</div></div>

<div class="wrap">
  <h1><?= $editar ? 'Editar produto' : 'Adicionar produto' ?></h1>

  <?php if ($mensagem): ?><p class="msg ok"><?= e($mensagem) ?></p><?php endif; ?>
  <?php if ($erro): ?><p class="msg erro"><?= e($erro) ?></p><?php endif; ?>

  <div class="painel">
    <form method="post" class="grelha">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="acao" value="guardar">
      <input type="hidden" name="id" value="<?= (int)($editar['id'] ?? 0) ?>">

      <label>Nome <input type="text" name="nome" required maxlength="120" value="<?= e($editar['nome'] ?? '') ?>"></label>
      <label>Categoria
        <select name="categoria">
          <?php foreach ($categorias as $valor => $rotulo): ?>
            <option value="<?= $valor ?>" <?= ($editar['categoria'] ?? '') === $valor ? 'selected' : '' ?>><?= $rotulo ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Preço (MT) <input type="number" step="0.01" min="1" name="preco" required value="<?= e((string)($editar['preco'] ?? '')) ?>"></label>
      <label>Tamanhos (separados por vírgula) <input type="text" name="tamanhos" placeholder="S,M,L,XL" value="<?= e($editar['tamanhos'] ?? '') ?>"></label>
      <label class="largo">Imagem (link ou img/nome.jpg, opcional) <input type="text" name="imagem" value="<?= e($editar['imagem'] ?? '') ?>"></label>
      <label class="largo">Descrição <textarea name="descricao"><?= e($editar['descricao'] ?? '') ?></textarea></label>

      <div class="largo acoes">
        <button type="submit"><?= $editar ? 'Guardar alterações' : 'Adicionar' ?></button>
        <?php if ($editar): ?><a class="btn sec" href="index.php" style="background:#eadfce;color:#2a1d14">Cancelar</a><?php endif; ?>
      </div>
    </form>
  </div>

  <h1>Produtos (<?= count($produtos) ?>)</h1>
  <div class="painel">
    <table>
      <thead><tr><th>Nome</th><th>Categoria</th><th>Preço</th><th>Estado</th><th>Acções</th></tr></thead>
      <tbody>
      <?php foreach ($produtos as $p): ?>
        <tr>
          <td><?= e($p['nome']) ?><br><span class="pequeno"><?= e($p['tamanhos']) ?></span></td>
          <td><?= e($categorias[$p['categoria']] ?? $p['categoria']) ?></td>
          <td><?= e(formatar_mt($p['preco'])) ?></td>
          <td><span class="etiqueta <?= $p['ativo'] ? 'entregue' : 'cancelada' ?>"><?= $p['ativo'] ? 'Visível' : 'Escondido' ?></span></td>
          <td>
            <div class="acoes">
              <a class="btn sec" style="background:#eadfce;color:#2a1d14" href="?editar=<?= (int)$p['id'] ?>">Editar</a>
              <form method="post">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <button class="sec" name="acao" value="alternar"><?= $p['ativo'] ? 'Esconder' : 'Mostrar' ?></button>
              </form>
              <form method="post" onsubmit="return confirm('Apagar este produto?')">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <button class="perigo" name="acao" value="apagar">Apagar</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
