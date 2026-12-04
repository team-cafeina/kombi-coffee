# MER / DER — Banco `kombi_coffee`

## Modelo Entidade-Relacionamento (MER)

```mermaid
erDiagram
    users {
        int id PK
        varchar name
        varchar email UK
        varchar password_hash
        varchar role
    }
    categorias {
        int id PK
        varchar nome UK
    }
    produtos {
        int id PK
        int categoria_id FK
        varchar sku UK
        varchar nome
        decimal preco_venda
        int estoque
        enum status
    }
    clientes {
        int id PK
        varchar nome
        varchar telefone
    }
    pedidos {
        int id PK
        int cliente_id FK
        enum status
        decimal total
    }
    pedidos_itens {
        int id PK
        int pedido_id FK
        int produto_id FK
        int quantidade
        decimal preco_unitario
    }
    movimentacoes_estoque {
        int id PK
        int produto_id FK
        int usuario_id FK
        enum tipo
        int quantidade
    }

    categorias ||--o{ produtos : "possui"
    clientes   ||--o{ pedidos  : "realiza"
    pedidos    ||--o{ pedidos_itens : "contém"
    produtos   ||--o{ pedidos_itens : "compõe"
    produtos   ||--o{ movimentacoes_estoque : "registra"
    users      ||--o{ movimentacoes_estoque : "realiza"
```

## Relacionamentos

| Entidade A | Cardinalidade | Entidade B | FK |
|---|---|---|---|
| `categorias` | 1 : N | `produtos` | `produtos.categoria_id` |
| `clientes` | 1 : N | `pedidos` | `pedidos.cliente_id` |
| `pedidos` | 1 : N | `pedidos_itens` | `pedidos_itens.pedido_id` |
| `produtos` | 1 : N | `pedidos_itens` | `pedidos_itens.produto_id` |
| `produtos` | 1 : N | `movimentacoes_estoque` | `movimentacoes_estoque.produto_id` |
| `users` | 1 : N | `movimentacoes_estoque` | `movimentacoes_estoque.usuario_id` |

## Modelo Dimensional/DER (tabelas e colunas)

O DER completo, com **todos os campos, tipos, PK/FK e restrições**, está em:

- [`dicionario-de-dados.md`](dicionario-de-dados.md)
- [`schema.md`](schema.md)
- [`../../../database/database.sql`](../../../database/database.sql)

### Entidades e atributos (resumo)

| Entidade | Atributos principais |
|---|---|
| **users** | id, name, email (UK), password_hash, role, aceitou_termos, termos_aceitos_em, created_at, updated_at |
| **categorias** | id, nome (UK), created_at |
| **produtos** | id, categoria_id (FK), sku (UK), nome, descrição, preço de venda/custo, estoque, estoque mínimo, status, imagem, created_at, updated_at |
| **clientes** | id, nome, email (UK), telefone, endereço, created_at |
| **pedidos** | id, cliente_id (FK), status, total, observações, created_at, updated_at |
| **pedidos_itens** | id, pedido_id (FK), produto_id (FK), quantidade, preço unitário |
| **movimentacoes_estoque** | id, produto_id (FK), usuario_id (FK, opcional), tipo, quantidade, observação, created_at |

## Notas do modelo

- A entidade **users** é independente (sem FK) — representa funcionários e administradores.
- **clientes** não possui login: o checkout coleta só nome/telefone.
- `pedidos_itens` guarda o **preço da venda**, preservando o histórico mesmo se o produto mudar de preço.
- `movimentacoes_estoque.usuario_id` pode ser `NULL` para movimentações geradas por pedidos do cardápio.

> O diagrama que pode ser **exportado do MySQL Workbench** está descrito em
> [`diagrama-mysql-workbench.md`](diagrama-mysql-workbench.md).
