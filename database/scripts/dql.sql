-- Consultas de leitura para demonstração e conferência do banco.
USE kombi_coffee;

-- 1. Cardápio público: somente produtos disponíveis por categoria.
SELECT c.nome AS categoria,
       p.id,
       p.sku,
       p.nome AS produto,
       p.descricao,
       p.preco_venda,
       p.estoque
FROM produtos AS p
INNER JOIN categorias AS c ON c.id = p.categoria_id
WHERE p.status = 'disponivel'
ORDER BY c.nome, p.nome;

-- 2. Produtos no estoque mínimo ou abaixo dele.
SELECT sku, nome, estoque, estoque_minimo, status
FROM produtos
WHERE estoque <= estoque_minimo
ORDER BY estoque - estoque_minimo, nome;

-- 3. Pedidos recentes, cliente, telefone e status atual.
SELECT p.id AS pedido,
       COALESCE(p.nome_cliente, c.nome) AS cliente,
       COALESCE(p.telefone_cliente, c.telefone) AS telefone,
       p.total,
       p.status,
       p.created_at
FROM pedidos AS p
INNER JOIN clientes AS c ON c.id = p.cliente_id
ORDER BY p.created_at DESC, p.id DESC;

-- 4. Itens de um pedido. Troque 1 pelo ID que deseja consultar.
SELECT pi.pedido_id,
       pr.sku,
       pr.nome AS produto,
       pi.quantidade,
       pi.preco_unitario,
       pi.quantidade * pi.preco_unitario AS subtotal
FROM pedidos_itens AS pi
INNER JOIN produtos AS pr ON pr.id = pi.produto_id
WHERE pi.pedido_id = 1
ORDER BY pr.nome;

-- 5. Histórico de entradas e saídas de estoque.
SELECT m.id,
       p.sku,
       p.nome AS produto,
       m.tipo,
       m.quantidade,
       m.observacao,
       m.created_at,
       u.name AS responsavel
FROM movimentacoes_estoque AS m
INNER JOIN produtos AS p ON p.id = m.produto_id
LEFT JOIN users AS u ON u.id = m.usuario_id
ORDER BY m.created_at DESC, m.id DESC;

-- 6. Quantidade de produtos por categoria.
SELECT c.nome AS categoria,
       COUNT(p.id) AS quantidade_produtos
FROM categorias AS c
LEFT JOIN produtos AS p ON p.categoria_id = c.id
GROUP BY c.id, c.nome
ORDER BY c.nome;

-- 7. Solicitações de franquia e seus status.
SELECT id, nome, email, status, created_at
FROM solicitacoes_franquia
ORDER BY created_at DESC, id DESC;
