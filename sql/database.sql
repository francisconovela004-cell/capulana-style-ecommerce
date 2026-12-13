-- Base de dados da loja "Capulana Style"

CREATE DATABASE IF NOT EXISTS loja_roupas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE loja_roupas;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  senha_hash VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  categoria ENUM('mulher','homem','crianca','acessorios') NOT NULL,
  preco DECIMAL(10,2) NOT NULL,
  descricao TEXT,
  tamanhos VARCHAR(100) DEFAULT 'S,M,L,XL',
  imagem VARCHAR(255) DEFAULT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS encomendas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_nome VARCHAR(120) NOT NULL,
  cliente_telefone VARCHAR(30) NOT NULL,
  bairro VARCHAR(120) NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  estado ENUM('nova','confirmada','entregue','cancelada') NOT NULL DEFAULT 'nova',
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS encomenda_itens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  encomenda_id INT NOT NULL,
  produto_id INT NOT NULL,
  nome VARCHAR(120) NOT NULL,
  tamanho VARCHAR(10) NOT NULL,
  quantidade INT NOT NULL,
  preco DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (encomenda_id) REFERENCES encomendas(id) ON DELETE CASCADE
);

-- Utilizador: admin | Palavra-passe: admin123  (MUDAR depois!)
INSERT INTO admins (usuario, senha_hash) VALUES
('admin', '$2y$10$l.9.oBrcM4X00RNQbrrWMOk739idci13F48tIM821.Q.ZsUJR2Wwe');

INSERT INTO produtos (nome, categoria, preco, descricao, tamanhos, imagem) VALUES
('Vestido Capulana Maputo', 'mulher', 1800.00, 'Vestido elegante em tecido de capulana, corte evasé.', 'S,M,L,XL', NULL),
('Conjunto Capulana Matola', 'mulher', 2400.00, 'Blusa e saia combinadas em estampado tradicional.', 'S,M,L', NULL),
('Blusa Algodão Branca', 'mulher', 650.00, 'Blusa fresca de algodão para o dia a dia.', 'S,M,L,XL', NULL),
('Camisa Homem', 'homem', 1500.00, 'Camisa de manga curta com estampado africano.', 'M,L,XL,XXL', NULL),
('T-shirt Básica Preta', 'homem', 450.00, 'T-shirt 100% algodão, confortável e resistente.', 'S,M,L,XL', NULL),
('Calças Jeans Slim', 'homem', 1300.00, 'Jeans de corte slim, azul escuro.', 'M,L,XL', NULL),
('Vestido Infantil Florido', 'crianca', 900.00, 'Vestido leve para meninas dos 3 aos 10 anos.', '4,6,8,10', NULL),
('Conjunto Desportivo Criança', 'crianca', 750.00, 'Calções e t-shirt para brincar à vontade.', '4,6,8,10', NULL),
('Lenço de Cabeça Capulana', 'acessorios', 300.00, 'Lenço em capulana, vários padrões.', 'Único', NULL),
('Bolsa de Capulana', 'acessorios', 850.00, 'Bolsa de ombro feita à mão.', 'Único', NULL);
