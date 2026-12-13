<?php
// ===== Configuração da loja =====

define('DB_HOST', 'localhost');
define('DB_NAME', 'loja_roupas');
define('DB_USER', 'root');
define('DB_PASS', '');            

define('LOJA_NOME', 'Capulana Style');
// Número de WhatsApp da loja
define('LOJA_WHATSAPP', '258841670103');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
    return $pdo;
}

function json_resposta($dados, int $codigo = 200): void {
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

function e(?string $texto): string {
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

function formatar_mt($valor): string {
    return number_format((float)$valor, 2, ',', ' ') . ' MT';
}