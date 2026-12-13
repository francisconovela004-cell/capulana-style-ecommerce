// ===== Configuração =====
const WHATSAPP = '258841670103'; // mesmo número do includes/config.php
const CHAVE_CARRINHO = 'capulana_carrinho_v1';

// Produtos de demonstração: usados se a API PHP não estiver disponível
// (assim a página também funciona aberta directamente no navegador).
const PRODUTOS_DEMO = [
  { id: 1, nome: 'Vestido Capulana Maputo', categoria: 'mulher', preco: 1800, descricao: 'Vestido elegante em tecido de capulana, corte evasé.', tamanhos: 'S,M,L,XL', imagem: null },
  { id: 2, nome: 'Conjunto Capulana Matola', categoria: 'mulher', preco: 2400, descricao: 'Blusa e saia combinadas em estampado tradicional.', tamanhos: 'S,M,L', imagem: null },
  { id: 3, nome: 'Blusa Algodão Branca', categoria: 'mulher', preco: 650, descricao: 'Blusa fresca de algodão para o dia a dia.', tamanhos: 'S,M,L,XL', imagem: null },
  { id: 4, nome: 'Camisa Capulana Homem', categoria: 'homem', preco: 1500, descricao: 'Camisa de manga curta com estampado africano.', tamanhos: 'M,L,XL,XXL', imagem: null },
  { id: 5, nome: 'T-shirt Básica Preta', categoria: 'homem', preco: 450, descricao: 'T-shirt 100% algodão, confortável e resistente.', tamanhos: 'S,M,L,XL', imagem: null },
  { id: 6, nome: 'Calças Jeans Slim', categoria: 'homem', preco: 1300, descricao: 'Jeans de corte slim, azul escuro.', tamanhos: 'M,L,XL', imagem: null },
  { id: 7, nome: 'Vestido Infantil Florido', categoria: 'crianca', preco: 900, descricao: 'Vestido leve para meninas dos 3 aos 10 anos.', tamanhos: '4,6,8,10', imagem: null },
  { id: 8, nome: 'Conjunto Desportivo Criança', categoria: 'crianca', preco: 750, descricao: 'Calções e t-shirt para brincar à vontade.', tamanhos: '4,6,8,10', imagem: null },
  { id: 9, nome: 'Lenço de Cabeça Capulana', categoria: 'acessorios', preco: 300, descricao: 'Lenço em capulana, vários padrões.', tamanhos: 'Único', imagem: null },
  { id: 10, nome: 'Bolsa de Capulana', categoria: 'acessorios', preco: 850, descricao: 'Bolsa de ombro feita à mão.', tamanhos: 'Único', imagem: null }
];

const EMOJIS = { mulher: '👗', homem: '👕', crianca: '🧒', acessorios: '👜' };
const CORES = [
  ['#b5451b', '#e8a317'], ['#1f6f5c', '#8fd16b'], ['#7a2a6d', '#e86f9a'],
  ['#1d4e89', '#5ec2e8'], ['#c2410c', '#fcd34d']
];

// ===== Estado =====
let produtos = [];
let categoria = 'todos';
let pesquisa = '';
let carrinho = carregarCarrinho();

// ===== Elementos =====
const $ = (id) => document.getElementById(id);
const grelha = $('grelha');
const estado = $('estado');
const painel = $('carrinho');
const fundo = $('fundo');

// ===== Utilitários =====
function mt(valor) {
  return Number(valor).toLocaleString('pt-PT', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' MT';
}

function escapar(texto) {
  const d = document.createElement('div');
  d.textContent = texto ?? '';
  return d.innerHTML;
}

function carregarCarrinho() {
  try {
    const dados = JSON.parse(localStorage.getItem(CHAVE_CARRINHO));
    return Array.isArray(dados) ? dados : [];
  } catch (_) {
    return [];
  }
}

function guardarCarrinho() {
  try { localStorage.setItem(CHAVE_CARRINHO, JSON.stringify(carrinho)); } catch (_) { /* ignora */ }
}

let temporizadorAviso;
function avisar(texto) {
  const el = $('aviso');
  el.textContent = texto;
  el.classList.add('mostrar');
  clearTimeout(temporizadorAviso);
  temporizadorAviso = setTimeout(() => el.classList.remove('mostrar'), 2200);
}

// ===== Carregar produtos =====
async function carregarProdutos() {
  try {
    const resp = await fetch('api/produtos.php', { headers: { Accept: 'application/json' } });
    if (!resp.ok) throw new Error('API indisponível');
    const dados = await resp.json();
    if (!Array.isArray(dados)) throw new Error('Resposta inválida');
    produtos = dados.map((p) => ({ ...p, preco: Number(p.preco) }));
  } catch (_) {
    produtos = PRODUTOS_DEMO;
  }
  desenharProdutos();
}

// ===== Catálogo =====
function desenharProdutos() {
  const termo = pesquisa.trim().toLowerCase();
  const lista = produtos.filter((p) =>
    (categoria === 'todos' || p.categoria === categoria) &&
    (!termo || p.nome.toLowerCase().includes(termo) || (p.descricao || '').toLowerCase().includes(termo))
  );

  estado.hidden = lista.length > 0;
  estado.textContent = 'Nenhuma peça encontrada.';

  grelha.innerHTML = lista.map((p) => {
    const [c1, c2] = CORES[p.id % CORES.length];
    const imagem = p.imagem
      ? `<img src="${escapar(p.imagem)}" alt="${escapar(p.nome)}" loading="lazy">`
      : (EMOJIS[p.categoria] || '🛍️');
    const opcoes = (p.tamanhos || 'Único').split(',')
      .map((t) => `<option value="${escapar(t.trim())}">${escapar(t.trim())}</option>`).join('');
    return `
      <article class="cartao">
        <div class="cartao-img" style="--c1:${c1};--c2:${c2}">${imagem}</div>
        <div class="cartao-corpo">
          <h3>${escapar(p.nome)}</h3>
          <p class="desc">${escapar(p.descricao)}</p>
          <span class="preco">${mt(p.preco)}</span>
          <select aria-label="Tamanho de ${escapar(p.nome)}" id="tam-${p.id}">${opcoes}</select>
          <button class="btn-add" data-id="${p.id}">Adicionar</button>
        </div>
      </article>`;
  }).join('');
}

// ===== Carrinho =====
function adicionar(id) {
  const produto = produtos.find((p) => p.id === id);
  if (!produto) return;
  const tamanho = $('tam-' + id).value;
  const existente = carrinho.find((i) => i.id === id && i.tamanho === tamanho);
  if (existente) existente.quantidade += 1;
  else carrinho.push({ id, nome: produto.nome, preco: produto.preco, tamanho, quantidade: 1 });
  guardarCarrinho();
  desenharCarrinho();
  avisar('Adicionado ao carrinho');
}

function alterarQuantidade(indice, delta) {
  const item = carrinho[indice];
  if (!item) return;
  item.quantidade += delta;
  if (item.quantidade <= 0) carrinho.splice(indice, 1);
  guardarCarrinho();
  desenharCarrinho();
}

function removerItem(indice) {
  carrinho.splice(indice, 1);
  guardarCarrinho();
  desenharCarrinho();
}

function totalCarrinho() {
  return carrinho.reduce((soma, i) => soma + i.preco * i.quantidade, 0);
}

function desenharCarrinho() {
  $('contador').textContent = carrinho.reduce((s, i) => s + i.quantidade, 0);
  $('total').textContent = mt(totalCarrinho());
  $('carrinhoRodape').hidden = carrinho.length === 0;

  if (carrinho.length === 0) {
    $('itens').innerHTML = '<p class="vazio">O carrinho está vazio.<br>Escolhe uma peça do catálogo.</p>';
    return;
  }

  $('itens').innerHTML = carrinho.map((i, n) => `
    <div class="item">
      <div>
        <div class="item-nome">${escapar(i.nome)}</div>
        <div class="item-info">Tamanho: ${escapar(i.tamanho)} · ${mt(i.preco)}</div>
        <div class="item-controlo">
          <button data-acao="menos" data-n="${n}" aria-label="Diminuir">−</button>
          <span>${i.quantidade}</span>
          <button data-acao="mais" data-n="${n}" aria-label="Aumentar">+</button>
          <button class="remover" data-acao="remover" data-n="${n}">Remover</button>
        </div>
      </div>
      <div class="item-preco">${mt(i.preco * i.quantidade)}</div>
    </div>`).join('');
}

function abrirPainel() {
  painel.classList.add('aberto');
  fundo.classList.add('aberto');
}
function fecharPainel() {
  painel.classList.remove('aberto');
  fundo.classList.remove('aberto');
}

// ===== Encomenda =====
function montarMensagem(dados, numeroEncomenda) {
  const linhas = carrinho.map((i) =>
    `• ${i.quantidade}x ${i.nome} (tam. ${i.tamanho}) — ${mt(i.preco * i.quantidade)}`);
  return [
    `Olá! Quero fazer uma encomenda${numeroEncomenda ? ' (n.º ' + numeroEncomenda + ')' : ''}:`,
    '',
    ...linhas,
    '',
    `Total: ${mt(totalCarrinho())}`,
    '',
    `Nome: ${dados.nome}`,
    `Telefone: ${dados.telefone}`,
    `Entrega: ${dados.bairro}`
  ].join('\n');
}

function validar(dados) {
  if (dados.nome.length < 2) return 'Escreve o teu nome.';
  if (!/^[+\d\s]{9,20}$/.test(dados.telefone)) return 'Telefone inválido ( ).';
  if (dados.bairro.length < 3) return 'Indica o bairro ou endereço de entrega.';
  return '';
}

async function enviarEncomenda(ev) {
  ev.preventDefault();
  const erro = $('erro');
  const dados = {
    nome: $('nome').value.trim(),
    telefone: $('telefone').value.trim(),
    bairro: $('bairro').value.trim()
  };

  const mensagemErro = validar(dados);
  if (mensagemErro) { erro.textContent = mensagemErro; erro.hidden = false; return; }
  erro.hidden = true;

  // Abre já a janela (os telemóveis bloqueiam janelas abertas depois de esperar pela rede)
  const janela = window.open('', '_blank');

  let numeroEncomenda = null;
  try {
    const resp = await fetch('api/encomenda.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ ...dados, itens: carrinho.map(({ id, tamanho, quantidade }) => ({ id, tamanho, quantidade })) })
    });
    if (resp.ok) numeroEncomenda = (await resp.json()).id ?? null;
  } catch (_) { /* sem servidor: segue só pelo WhatsApp */ }

  const url = `https://wa.me/${WHATSAPP}?text=${encodeURIComponent(montarMensagem(dados, numeroEncomenda))}`;
  if (janela) janela.location.href = url;
  else window.location.href = url;

  carrinho = [];
  guardarCarrinho();
  desenharCarrinho();
  $('formEncomenda').reset();
  fecharPainel();
  avisar('Encomenda enviada. Obrigado!');
}

// ===== Eventos =====
$('filtros').addEventListener('click', (ev) => {
  const botao = ev.target.closest('.filtro');
  if (!botao) return;
  document.querySelectorAll('.filtro').forEach((b) => b.classList.remove('activo'));
  botao.classList.add('activo');
  categoria = botao.dataset.cat;
  desenharProdutos();
});

$('pesquisa').addEventListener('input', (ev) => { pesquisa = ev.target.value; desenharProdutos(); });

grelha.addEventListener('click', (ev) => {
  const botao = ev.target.closest('.btn-add');
  if (botao) adicionar(Number(botao.dataset.id));
});

$('itens').addEventListener('click', (ev) => {
  const botao = ev.target.closest('button[data-acao]');
  if (!botao) return;
  const n = Number(botao.dataset.n);
  if (botao.dataset.acao === 'mais') alterarQuantidade(n, 1);
  else if (botao.dataset.acao === 'menos') alterarQuantidade(n, -1);
  else removerItem(n);
});

$('abrirCarrinho').addEventListener('click', abrirPainel);
$('fecharCarrinho').addEventListener('click', fecharPainel);
fundo.addEventListener('click', fecharPainel);
document.addEventListener('keydown', (ev) => { if (ev.key === 'Escape') fecharPainel(); });
$('formEncomenda').addEventListener('submit', enviarEncomenda);

// ===== Arranque =====
desenharCarrinho();
carregarProdutos();
