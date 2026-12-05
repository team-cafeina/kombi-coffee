-- Produtos do "Especial de Natal" do cardápio.
-- Os cards em frontend/pages/cardapio.php usam os IDs fixos 11, 12 e 13,
-- então eles precisam existir no banco para entrarem na sacola e virarem pedido.
INSERT INTO produtos (id, categoria_id, sku, nome, descricao, preco_venda, preco_custo, estoque, estoque_minimo, status, imagem)
VALUES
    (
        11,
        (SELECT id FROM categorias WHERE nome = 'Doces'),
        'NAT-001',
        'KOMBI Strawberry Pie',
        'Torta de morango natalina',
        90.00,
        0.00,
        20,
        5,
        'disponivel',
        'assets/images/tortagg.png'
    ),
    (
        12,
        (SELECT id FROM categorias WHERE nome = 'Cafés'),
        'NAT-002',
        'Avelã Caramelo Latte',
        'Latte de caramelo com extrato de avelã',
        15.90,
        0.00,
        20,
        5,
        'disponivel',
        'assets/images/avelazao.png'
    ),
    (
        13,
        (SELECT id FROM categorias WHERE nome = 'Doces'),
        'NAT-003',
        'Cesta de Natal KOMBI',
        '10 cookies artesanais, uma caneca exclusiva e uma pelúcia natalina do mascote KOMBI.',
        249.90,
        0.00,
        20,
        5,
        'disponivel',
        'assets/images/cesta-pelucia.jpg'
    )
ON DUPLICATE KEY UPDATE
    nome = VALUES(nome),
    descricao = VALUES(descricao),
    preco_venda = VALUES(preco_venda),
    imagem = VALUES(imagem);
