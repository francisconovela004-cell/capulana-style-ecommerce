# Capulana Style — Loja de roupa com encomendas por WhatsApp

Projecto de Web Design (HTML, CSS, JavaScript e PHP + MySQL).

## O que faz
- Catálogo com filtros por categoria e pesquisa
- Carrinho guardado no navegador (localStorage)
- Encomenda por WhatsApp (`wa.me`) com mensagem já preenchida
- A encomenda também é guardada na base de dados (PHP)
- Painel de administração: login, gerir produtos, ver e actualizar encomendas

## Como correr (XAMPP / WAMP)
1. Copia a pasta `loja-roupas` para `htdocs` (XAMPP) ou `www` (WAMP).
2. Abre o phpMyAdmin e importa `sql/database.sql`.
3. Em `includes/config.php`, confirma os dados da base de dados e coloca o teu número de WhatsApp em `LOJA_WHATSAPP`.
4. Em `js/app.js`, altera `WHATSAPP` para o mesmo número (código do país + número, sem `+`).
5. Abre `http://localhost/loja-roupas/` (loja) e `http://localhost/loja-roupas/admin/login.php` (painel).

**Painel:** utilizador `admin`, palavra-passe `admin123` (muda depois).

> Sem PHP, a loja abre na mesma (`index.html`) com produtos de demonstração, mas as encomendas só vão pelo WhatsApp.

## Estrutura
```
index.html          página da loja
css/estilo.css      estilos da loja
js/app.js           catálogo, carrinho, WhatsApp
api/produtos.php    lista de produtos (JSON)
api/encomenda.php   guarda encomendas
admin/              painel (login, produtos, encomendas)
includes/           config e autenticação
sql/database.sql    tabelas e dados de exemplo
```

## Ideias para melhorar (pontos extra)
- Fotos reais dos produtos na pasta `img/produtos/`
- Pagamento por M-Pesa / e-Mola (simulado)
- Página de detalhe do produto
- Estatísticas de vendas no painel
