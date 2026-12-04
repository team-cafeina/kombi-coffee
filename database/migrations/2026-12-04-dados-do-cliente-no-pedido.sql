ALTER TABLE pedidos
    ADD COLUMN nome_cliente VARCHAR(120) NULL AFTER cliente_id,
    ADD COLUMN telefone_cliente VARCHAR(30) NULL AFTER nome_cliente;