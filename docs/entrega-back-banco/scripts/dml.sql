-- ==========================================================
-- KOMBI COFFEE - DML (dados iniciais de teste)
-- INSERTs com ON DUPLICATE KEY UPDATE (reexecutaveis).
-- Credenciais: admin@kombicoffee.com/admin123 | funcionario@kombicoffee.com/func123
-- ==========================================================

USE kombi_coffee;

-- ==========================================================
-- DADOS INICIAIS DE TESTE
-- Os INSERTs usam ON DUPLICATE KEY UPDATE para poderem ser
-- executados novamente sem duplicar registros.
--
-- Credenciais de teste (senhas geradas com password_hash()):
--   Administrador -> admin@kombicoffee.com / admin123
--   Funcionário   -> funcionario@kombicoffee.com / func123
-- ==========================================================

INSERT INTO users (name, email, password_hash, role, aceitou_termos, termos_aceitos_em)
VALUES
    (
        'Administrador',
        'admin@kombicoffee.com',
        '$2y$10$xOP.t9X6SVb7AuhsVYoDp.FZA95csfynCehcYNaZZQFYZQmxJjOOO',
        'admin',
        1,
        NOW()
    ),
    (
        'Funcionário',
        'funcionario@kombicoffee.com',
        '$2y$10$QutG/UFh0AvEW73/1JKzKOwM4Y/1WGZ9yapWSVj/KDm23PRBPiE4C',
        'funcionario',
        1,
        NOW()
    )
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    password_hash = VALUES(password_hash),
    role = VALUES(role);

INSERT INTO categorias (nome)
VALUES
    ('Cafés'),
    ('Bebidas Frias'),
    ('Salgados'),
    ('Doces')
ON DUPLICATE KEY UPDATE nome = VALUES(nome);

INSERT INTO produtos (categoria_id, sku, nome, descricao, preco_venda, preco_custo, estoque, estoque_minimo, status)
VALUES
    (
        (SELECT id FROM categorias WHERE nome = 'Cafés'),
        'CAF-001',
        'Café Espresso',
        'Café espresso encorpado, servido em xícara de 30 ml.',
        6.00,
        2.00,
        100,
        10,
        'disponivel'
    ),
    (
        (SELECT id FROM categorias WHERE nome = 'Cafés'),
        'CAF-002',
        'Cappuccino',
        'Café espresso com leite vaporizado e espuma cremosa.',
        9.50,
        3.50,
        80,
        10,
        'disponivel'
    ),
    (
        (SELECT id FROM categorias WHERE nome = 'Bebidas Frias'),
        'BEB-001',
        'Cold Brew',
        'Café extraído a frio por 12 horas, servido com gelo.',
        12.00,
        5.00,
        30,
        5,
        'disponivel'
    ),
    (
        (SELECT id FROM categorias WHERE nome = 'Salgados'),
        'SAL-001',
        'Pão de Queijo',
        'Pão de queijo artesanal, assado na hora.',
        7.00,
        3.00,
        0,
        10,
        'esgotado'
    ),
    (
        (SELECT id FROM categorias WHERE nome = 'Doces'),
        'DOC-001',
        'Brownie',
        'Brownie de chocolate meio amargo com castanhas.',
        8.50,
        3.20,
        12,
        5,
        'disponivel'
    ),
    (
        (SELECT id FROM categorias WHERE nome = 'Doces'),
        'DOC-002',
        'Bolo de Cenoura',
        'Fatia de bolo de cenoura com cobertura de chocolate.',
        9.00,
        3.50,
        8,
        5,
        'indisponivel'
    )
ON DUPLICATE KEY UPDATE
    categoria_id = VALUES(categoria_id),
    nome = VALUES(nome),
    descricao = VALUES(descricao),
    preco_venda = VALUES(preco_venda),
    preco_custo = VALUES(preco_custo),
    estoque = VALUES(estoque),
    estoque_minimo = VALUES(estoque_minimo),
    status = VALUES(status);

INSERT INTO clientes (nome, email, telefone, endereco)
VALUES
    ('Maria Silva', 'maria.silva@email.com', '(11) 99999-0001', 'Rua das Flores, 123'),
    ('João Souza', 'joao.souza@email.com', '(11) 98888-0002', 'Avenida Paulista, 456'),
    ('Ana Lima', 'ana.lima@email.com', '(11) 97777-0003', 'Rua do Sol, 789')
ON DUPLICATE KEY UPDATE
    nome = VALUES(nome),
    telefone = VALUES(telefone),
    endereco = VALUES(endereco);
