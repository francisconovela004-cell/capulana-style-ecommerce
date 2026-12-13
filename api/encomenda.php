<?php
// Recebe uma encomenda (JSON) e guarda-a na base de dados.
// Os preços são lidos da base de dados, nunca do navegador.
require __DIR__ . '/../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_resposta(['erro' => 'Método não permitido.'], 405);
}

$dados = json_decode(file_get_contents('php://input'), true);
if (!is_array($dados)) {
    json_resposta(['erro' => 'Dados inválidos.'], 400);
}

$nome     = trim((string)($dados['nome'] ?? ''));
$telefone = trim((string)($dados['telefone'] ?? ''));
$bairro   = trim((string)($dados['bairro'] ?? ''));
$itens    = $dados['itens'] ?? [];

if (mb_strlen($nome) < 2 || mb_strlen($nome) > 120) {
    json_resposta(['erro' => 'Nome inválido.'], 422);
}
if (!preg_match('/^[+\d\s]{9,20}$/', $telefone)) {
    json_resposta(['erro' => 'Telefone inválido.'], 422);
}
if (mb_strlen($bairro) < 3 || mb_strlen($bairro) > 120) {
    json_resposta(['erro' => 'Endereço inválido.'], 422);
}
if (!is_array($itens) || count($itens) === 0 || count($itens) > 50) {
    json_resposta(['erro' => 'Carrinho inválido.'], 422);
}

try {
    $pdo = db();
    $pdo->beginTransaction();

    $busca = $pdo->prepare('SELECT id, nome, preco FROM produtos WHERE id = ? AND ativo = 1');
    $linhas = [];
    $total = 0;

    foreach ($itens as $item) {
        $id  = (int)($item['id'] ?? 0);
        $qtd = (int)($item['quantidade'] ?? 0);
        $tam = mb_substr(trim((string)($item['tamanho'] ?? '')), 0, 10);

        if ($id <= 0 || $qtd < 1 || $qtd > 20 || $tam === '') {
            throw new InvalidArgumentException('Item inválido.');
        }
        $busca->execute([$id]);
        $produto = $busca->fetch();
        if (!$produto) {
            throw new InvalidArgumentException('Produto indisponível.');
        }
        $total += $produto['preco'] * $qtd;
        $linhas[] = [$produto, $tam, $qtd];
    }

    $pdo->prepare(
        'INSERT INTO encomendas (cliente_nome, cliente_telefone, bairro, total) VALUES (?, ?, ?, ?)'
    )->execute([$nome, $telefone, $bairro, $total]);
    $encomendaId = (int)$pdo->lastInsertId();

    $inserir = $pdo->prepare(
        'INSERT INTO encomenda_itens (encomenda_id, produto_id, nome, tamanho, quantidade, preco)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    foreach ($linhas as [$produto, $tam, $qtd]) {
        $inserir->execute([$encomendaId, $produto['id'], $produto['nome'], $tam, $qtd, $produto['preco']]);
    }

    $pdo->commit();
    json_resposta(['id' => $encomendaId, 'total' => $total], 201);
} catch (InvalidArgumentException $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    json_resposta(['erro' => $e->getMessage()], 422);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    json_resposta(['erro' => 'Erro ao guardar a encomenda.'], 500);
}
