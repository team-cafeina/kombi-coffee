# Dicionário de dados — `kombi_coffee`

Legenda: **PK** chave primária · **FK** chave estrangeira · **UK** valor único · **NN** obrigatório.

## `users` — contas de acesso

| Campo | Tipo | Nulo | Padrão | Chave | Descrição |
|---|---|---|---|---|---|
| `id` | INT UNSIGNED | não | auto | PK | Identificador do usuário |
| `name` | VARCHAR(120) | não | — | | Nome do usuário |
| `email` | VARCHAR(180) | não | — | UK | E-mail usado no login |
| `password_hash` | VARCHAR(255) | não | — | | Hash SHA/bcrypt gerado por `password_hash()` |
| `role` | VARCHAR(50) | não | `funcionario` | | Perfil: `admin` ou `funcionario` |
| `aceitou_termos` | TINYINT(1) | não | `0` | | Aceite dos termos no primeiro login |
| `termos_aceitos_em` | DATETIME | sim | — | | Data/hora do aceite |
| `created_at` | TIMESTAMP | não | NOW() | | Criação do registro |
| `updated_at` | TIMESTAMP | não | NOW() | | Última atualização (auto) |

## `categorias` — categorias do cardápio

| Campo | Tipo | Nulo | Padrão | Chave | Descrição |
|---|---|---|---|---|---|
| `id` | INT UNSIGNED | não | auto | PK | Identificador |
| `nome` | VARCHAR(60) | não | — | UK | Ex.: Cafés, Bebidas Frias |
| `created_at` | TIMESTAMP | não | NOW() | | Criação |

## `produtos` — itens do cardápio

| Campo | Tipo | Nulo | Padrão | Chave | Descrição |
|---|---|---|---|---|---|
| `id` | INT UNSIGNED | não | auto | PK | Identificador |
| `categoria_id` | INT UNSIGNED | não | — | FK → `categorias.id` | Categoria do produto |
| `sku` | VARCHAR(50) | não | — | UK | Código do produto |
| `nome` | VARCHAR(120) | não | — | | Nome exibido |
| `descricao` | TEXT | sim | — | | Descrição do produto |
| `preco_venda` | DECIMAL(10,2) | não | — | | Preço ao cliente |
| `preco_custo` | DECIMAL(10,2) | não | `0` | | Custo interno |
| `estoque` | INT UNSIGNED | não | `0` | | Saldo disponível |
| `estoque_minimo` | INT UNSIGNED | não | `5` | | Alerta de reposição |
| `status` | ENUM('disponivel','indisponivel','esgotado') | não | `disponivel` | | Visibilidade no cardápio |
| `imagem` | VARCHAR(255) | sim | — | | Caminho/URL da foto |
| `created_at` / `updated_at` | TIMESTAMP | não | NOW() | | Auditoria |

## `clientes` — clientes do checkout

| Campo | Tipo | Nulo | Padrão | Chave | Descrição |
|---|---|---|---|---|---|
| `id` | INT UNSIGNED | não | auto | PK | Identificador |
| `nome` | VARCHAR(120) | não | — | | Nome do cliente |
| `email` | VARCHAR(180) | sim | — | UK | E-mail (opcional) |
| `telefone` | VARCHAR(20) | sim | — | | Telefone para contato |
| `endereco` | VARCHAR(255) | sim | — | | Endereço de entrega |
| `created_at` | TIMESTAMP | não | NOW() | | Criação |

> Cliente **não tem senha nem login** — só informa nome e telefone no checkout.

## `pedidos` — pedidos

| Campo | Tipo | Nulo | Padrão | Chave | Descrição |
|---|---|---|---|---|---|
| `id` | INT UNSIGNED | não | auto | PK | Número do pedido |
| `cliente_id` | INT UNSIGNED | não | — | FK → `clientes.id` | Cliente do pedido |
| `status` | ENUM('recebido','em_preparo','pronto','entregue','cancelado') | não | `recebido` | | Andamento |
| `total` | DECIMAL(10,2) | não | `0` | | Valor total |
| `observacoes` | TEXT | sim | — | | Observações do cliente |
| `created_at` / `updated_at` | TIMESTAMP | não | NOW() | | Auditoria |

## `pedidos_itens` — itens de cada pedido

| Campo | Tipo | Nulo | Padrão | Chave | Descrição |
|---|---|---|---|---|---|
| `id` | INT UNSIGNED | não | auto | PK | Identificador |
| `pedido_id` | INT UNSIGNED | não | — | FK → `pedidos.id` | Pedido relacionado |
| `produto_id` | INT UNSIGNED | não | — | FK → `produtos.id` | Produto vendido |
| `quantidade` | INT UNSIGNED | não | `1` | | Unidades |
| `preco_unitario` | DECIMAL(10,2) | não | — | | Preço no momento da venda |

## `movimentacoes_estoque` — entradas e saídas

| Campo | Tipo | Nulo | Padrão | Chave | Descrição |
|---|---|---|---|---|---|
| `id` | INT UNSIGNED | não | auto | PK | Identificador |
| `produto_id` | INT UNSIGNED | não | — | FK → `produtos.id` | Produto movimentado |
| `usuario_id` | INT UNSIGNED | **sim** | — | FK → `users.id` | Funcionário responsável; `NULL` = pedido do cliente |
| `tipo` | ENUM('entrada','saida') | não | — | | Tipo da movimentação |
| `quantidade` | INT UNSIGNED | não | — | | Quantidade (> 0) |
| `observacao` | VARCHAR(255) | sim | — | | Descrição da movimentação |
| `created_at` | TIMESTAMP | não | NOW() | | Data/hora |

**Total: 7 tabelas, 50 campos, 6 chaves estrangeiras.**
