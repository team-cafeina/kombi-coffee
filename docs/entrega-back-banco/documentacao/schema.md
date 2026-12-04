# Schema do banco `kombi_coffee`

Banco relacional MySQL/MariaDB (testado em MariaDB 10.4.32 / XAMPP).
Charset `utf8mb4`, collation `utf8mb4_unicode_ci`, engine **InnoDB**.

## Visão geral

| # | Tabela | Finalidade | PK |
|---|---|---|---|
| 1 | `users` | Contas de admin/funcionários (acesso ao painel) | `id` |
| 2 | `categorias` | Agrupamento dos produtos do cardápio | `id` |
| 3 | `produtos` | Itens vendidos (preço, estoque, imagem, status) | `id` |
| 4 | `clientes` | Dados de contato/entrega (sem login) | `id` |
| 5 | `pedidos` | Cabeçalho do pedido (status, total) | `id` |
| 6 | `pedidos_itens` | Itens de cada pedido + preço da venda | `id` |
| 7 | `movimentacoes_estoque` | Histórico de entradas e saídas | `id` |

## Chaves estrangeiras (6)

| FK | Tabela.coluna | Referência | ON DELETE | ON UPDATE |
|---|---|---|---|---|
| `fk_produtos_categoria` | `produtos.categoria_id` | `categorias.id` | RESTRICT | CASCADE |
| `fk_pedidos_cliente` | `pedidos.cliente_id` | `clientes.id` | RESTRICT | CASCADE |
| `fk_itens_pedido` | `pedidos_itens.pedido_id` | `pedidos.id` | CASCADE | CASCADE |
| `fk_itens_produto` | `pedidos_itens.produto_id` | `produtos.id` | RESTRICT | CASCADE |
| `fk_movimentacao_produto` | `movimentacoes_estoque.produto_id` | `produtos.id` | RESTRICT | CASCADE |
| `fk_movimentacao_usuario` | `movimentacoes_estoque.usuario_id` | `users.id` | RESTRICT | CASCADE |

`movimentacoes_estoque.usuario_id` é **nullable**: quando o cliente faz um pedido
pelo cardápio (sem login), a movimentação de estoque fica sem usuário.

## Cardinalidades (MER)

- `categorias` **1:N** `produtos`
- `clientes` **1:N** `pedidos`
- `pedidos` **1:N** `pedidos_itens`
- `produtos` **1:N** `pedidos_itens`
- `produtos` **1:N** `movimentacoes_estoque`
- `users` **1:N** `movimentacoes_estoque`

## Regras de integridade aplicadas

- `sku` de produto e `email` de usuário/cliente são **UNIQUE**
- Exclusão de categoria/produto com vínculos é bloqueada (`RESTRICT`)
- Exclusão de pedido apaga seus itens (`CASCADE`)
- `pedidos_itens.preco_unitario` guarda o preço **no momento da venda**
- Cada movimentação de estoque atualiza `produtos.estoque` na **mesma transação**
- Saída nunca deixa estoque negativo (bloqueio no back-end com `SELECT ... FOR UPDATE`)

## Arquivos do schema

- `scripts/ddl.sql` — criação completa (7 tabelas)
- `scripts/dml.sql` — dados iniciais
- `scripts/migrations/` — evolução em 3 etapas
- `scripts/dump/kombi_coffee_dump.sql` — dump completo do banco
