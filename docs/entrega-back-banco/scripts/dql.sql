-- ==========================================================
-- KOMBI COFFEE - DQL (consultas ao banco)
-- Comandos SELECT usados para demonstrar a leitura dos dados.
-- Execute depois do ddl.sql + dml.sql (ou importe o dump).
-- ==========================================================

USE kombi_coffee;

-- 1. Cardápio público: produtos disponíveis com sua categoria
SELECT p.id, p.nome, p.sku, c.nome AS categoria, p.preco_venda, p.estoque
FROM produtos AS p
INNER JOIN categorias AS c ON c.id = p.categoria_id
WHERE p.status = 'disponivel'
ORDER BY c.nome, p.nome;

-- 2. Consulta de um produto específico (usada no formulário de edição)
SELECT p.*, c.nome AS categoria
FROM produtos AS p
INNER JOIN categorias AS c ON c.id = p.categoria_id
WHERE p.id = 1;

-- 3. Busca de produto por nome (campo de busca do cardápio)
SELECT id, nome, preco_venda, estoque
FROM produtos
WHERE nome LIKE '%Café%' AND status = 'disponivel';

-- 4. Quantidade de produtos por categoria
SELECT c.nome AS categoria, COUNT(p.id) AS total_produtos
FROM categorias AS c
LEFT JOIN produtos AS p ON p.categoria_id = c.id
GROUP BY c.id, c.nome
ORDER BY total_produtos DESC;

-- 5. Produtos abaixo do estoque mínimo (reposição)
SELECT id, nome, sku, estoque, estoque_minimo
FROM produtos
WHERE estoque < estoque_minimo
ORDER BY estoque;

-- 6. Histórico de movimentações de estoque (quem fez cada uma)
SELECT m.id, p.nome AS produto, m.tipo, m.quantidade,
       COALESCE(u.name, 'Cliente (cardápio)') AS responsavel, m.created_at
FROM movimentacoes_estoque AS m
INNER JOIN produtos AS p ON p.id = m.produto_id
LEFT JOIN users AS u ON u.id = m.usuario_id
ORDER BY m.created_at DESC;

-- 7. Entradas e saídas acumuladas por produto
SELECT p.nome AS produto, p.estoque AS saldo_atual,
       SUM(CASE WHEN m.tipo = 'entrada' THEN m.quantidade ELSE 0 END) AS entradas,
       SUM(CASE WHEN m.tipo = 'saida' THEN m.quantidade ELSE 0 END) AS saidas
FROM produtos AS p
LEFT JOIN movimentacoes_estoque AS m ON m.produto_id = p.id
GROUP BY p.id, p.nome, p.estoque;

-- 8. Pedidos com o nome do cliente
SELECT pe.id, pe.status, pe.total, cl.nome AS cliente, cl.telefone, pe.created_at
FROM pedidos AS pe
INNER JOIN clientes AS cl ON cl.id = pe.cliente_id
ORDER BY pe.created_at DESC;

-- 9. Detalhe de um pedido (itens)
SELECT it.id, pr.nome AS produto, it.quantidade,
       it.preco_unitario, (it.quantidade * it.preco_unitario) AS subtotal
FROM pedidos_itens AS it
INNER JOIN produtos AS pr ON pr.id = it.produto_id
WHERE it.pedido_id = 1;

-- 10. Faturamento por status do pedido
SELECT status, COUNT(*) AS pedidos, SUM(total) AS faturamento
FROM pedidos
GROUP BY status;

-- 11. Produtos mais vendidos
SELECT pr.nome AS produto, SUM(it.quantidade) AS unidades_vendidas,
       SUM(it.quantidade * it.preco_unitario) AS receita
FROM pedidos_itens AS it
INNER JOIN produtos AS pr ON pr.id = it.produto_id
GROUP BY pr.id, pr.nome
ORDER BY unidades_vendidas DESC;

-- 12. Contas de acesso ao painel
SELECT id, name, email, role, aceitou_termos, created_at
FROM users
ORDER BY role, name;

-- 13. Clientes que já fizeram pedidos
SELECT cl.id, cl.nome, cl.telefone, COUNT(pe.id) AS total_pedidos
FROM clientes AS cl
INNER JOIN pedidos AS pe ON pe.cliente_id = cl.id
GROUP BY cl.id, cl.nome, cl.telefone;

-- 14. Pedidos feitos por um cliente (busca por telefone)
SELECT pe.id, pe.status, pe.total, pe.created_at
FROM pedidos AS pe
INNER JOIN clientes AS cl ON cl.id = pe.cliente_id
WHERE cl.telefone = '(11) 99999-0001';

-- 15. Resumo geral do banco
SELECT
    (SELECT COUNT(*) FROM categorias)      AS categorias,
    (SELECT COUNT(*) FROM produtos)        AS produtos,
    (SELECT COUNT(*) FROM clientes)        AS clientes,
    (SELECT COUNT(*) FROM pedidos)         AS pedidos,
    (SELECT COUNT(*) FROM movimentacoes_estoque) AS movimentacoes;
