-- ==========================================================
-- KOMBI COFFEE — BANCO DE DADOS
-- Projeto Integrador — Sistemas para Internet (Senac)
-- MySQL / phpMyAdmin / XAMPP
-- ==========================================================
-- Este arquivo cria a estrutura do banco e insere dados
-- iniciais de teste (categorias, produtos, clientes e usuários).
--
-- Como usar:
--   1. Abra o phpMyAdmin.
--   2. Importe este arquivo (Import > Choose File > Go).
--   3. O banco "kombi_coffee" será criado automaticamente.
--
-- Observação: se o banco já existir com a estrutura antiga,
-- apague o banco "kombi_coffee" e importe este arquivo de novo.
-- ==========================================================

CREATE DATABASE IF NOT EXISTS kombi_coffee
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE kombi_coffee;

-- ==========================================================
-- USUÁRIOS DO SISTEMA (funcionários e administradores)
-- Autenticação com password_hash() / password_verify().
-- role: 'admin' (acesso total) ou 'funcionario' (painel).
-- ==========================================================

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'funcionario',
    aceitou_termos TINYINT(1) NOT NULL DEFAULT 0,
    termos_aceitos_em DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- INTERESSE EM FRANQUIA ENVIADO PELO FORMULÁRIO PÚBLICO
CREATE TABLE IF NOT EXISTS solicitacoes_franquia (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(180) NOT NULL,
    mensagem TEXT NOT NULL,
    status ENUM('nova', 'em_atendimento', 'concluida') NOT NULL DEFAULT 'nova',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================================
-- CATEGORIAS DO CARDÁPIO
-- Ex.: Cafés, Bebidas Frias, Salgados, Doces.
-- ==========================================================

CREATE TABLE IF NOT EXISTS categorias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(60) NOT NULL UNIQUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================================
-- PRODUTOS DO CARDÁPIO
-- Relacionamento: categorias (1) ---- (N) produtos
-- status: disponivel, indisponivel ou esgotado.
-- ==========================================================

CREATE TABLE IF NOT EXISTS produtos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT UNSIGNED NOT NULL,
    sku VARCHAR(50) NOT NULL UNIQUE,
    nome VARCHAR(120) NOT NULL,
    descricao TEXT,
    preco_venda DECIMAL(10,2) NOT NULL,
    preco_custo DECIMAL(10,2) NOT NULL DEFAULT 0,
    estoque INT UNSIGNED NOT NULL DEFAULT 0,
    estoque_minimo INT UNSIGNED NOT NULL DEFAULT 5,
    status ENUM('disponivel', 'indisponivel', 'esgotado') NOT NULL DEFAULT 'disponivel',
    imagem VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_produtos_categoria
        FOREIGN KEY (categoria_id) REFERENCES categorias(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ==========================================================
-- CLIENTES
-- Dados usados para contato e entrega dos pedidos.
-- ==========================================================

CREATE TABLE IF NOT EXISTS clientes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(180) UNIQUE,
    telefone VARCHAR(20),
    endereco VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================================
-- PEDIDOS
-- Relacionamento: clientes (1) ---- (N) pedidos
-- status: recebido, em_preparo, pronto, entregue ou cancelado.
-- ==========================================================

CREATE TABLE IF NOT EXISTS pedidos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT UNSIGNED NOT NULL,
    nome_cliente VARCHAR(120) NULL,
    telefone_cliente VARCHAR(30) NULL,
    status ENUM('recebido', 'em_preparo', 'pronto', 'entregue', 'cancelado')
        NOT NULL DEFAULT 'recebido',
    total DECIMAL(10,2) NOT NULL DEFAULT 0,
    observacoes TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_pedidos_cliente
        FOREIGN KEY (cliente_id) REFERENCES clientes(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ==========================================================
-- ITENS DO PEDIDO
-- Relacionamento: pedidos (1) ---- (N) pedidos_itens
--                 produtos (1) ---- (N) pedidos_itens
-- Guarda o preço do momento da venda (histórico).
-- ==========================================================

CREATE TABLE IF NOT EXISTS pedidos_itens (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT UNSIGNED NOT NULL,
    produto_id INT UNSIGNED NOT NULL,
    quantidade INT UNSIGNED NOT NULL DEFAULT 1,
    preco_unitario DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_itens_pedido
        FOREIGN KEY (pedido_id) REFERENCES pedidos(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_itens_produto
        FOREIGN KEY (produto_id) REFERENCES produtos(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ==========================================================
-- MOVIMENTAÇÕES DE ESTOQUE
-- Registro de entradas e saídas exigido pela definição do projeto.
-- Cada movimentação atualiza o campo produtos.estoque na mesma transação.
-- ==========================================================

CREATE TABLE IF NOT EXISTS movimentacoes_estoque (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    produto_id INT UNSIGNED NOT NULL,
    -- NULL = movimentação gerada pelo cliente no cardápio (sem login)
    usuario_id INT UNSIGNED NULL,
    tipo ENUM('entrada', 'saida') NOT NULL,
    quantidade INT UNSIGNED NOT NULL,
    observacao VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_movimentacao_produto
        FOREIGN KEY (produto_id) REFERENCES produtos(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_movimentacao_usuario
        FOREIGN KEY (usuario_id) REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ==========================================================

