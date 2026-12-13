<?php
// Devolve os produtos activos em JSON (usado por js/app.js)
require __DIR__ . '/../includes/config.php';

try {
    $stmt = db()->query(
        'SELECT id, nome, categoria, preco, descricao, tamanhos, imagem
         FROM produtos WHERE ativo = 1 ORDER BY id'
    );
    json_resposta($stmt->fetchAll());
} catch (Throwable $e) {
    json_resposta(['erro' => 'Não foi possível carregar os produtos.'], 500);
}
