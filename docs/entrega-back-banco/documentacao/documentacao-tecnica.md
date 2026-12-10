# Documentação técnica — Back-end e Banco de Dados

Projeto: **Kombi Coffee** · PHP puro + MySQL/MariaDB (XAMPP)

---

## 1. Estrutura do back-end

```
backend/
├── config/
│   ├── bootstrap.php          # ponto de entrada: sessão + conexão + models
│   ├── connection.example.php # exemplo de conexão PDO
│   ├── database.example.php   # exemplo de credenciais
│   ├── connection.php         # local (não versionado)
│   └── database.php           # local (não versionado)
├── models/
│   ├── User.php                   # usuários do painel
│   ├── Categoria.php              # categorias (CRUD + contagem)
│   ├── Produto.php                # produtos (CRUD + listagens)
│   ├── Cliente.php                # clientes do checkout
│   ├── Pedido.php                 # pedidos e itens (transação)
│   └── MovimentoEstoque.php       # entradas/saídas (transação)
└── services/
    ├── Auth.php                   # login, sessão, CSRF, proteção de páginas
    └── Carrinho.php               # carrinho na sessão (sem tabela)
```

### Fluxo de uma requisição

```
Página PHP → require bootstrap.php → $pdo (PDO) → Model → MySQL
                       ↓
              session_start() + CSRF + helpers
```

`bootstrap.php` inicia a sessão, exige os arquivos de configuração, cria `$pdo`
e carrega todos os models/services. Se `connection.php` ou `database.php` não
existirem, exige que os exemplos sejam copiados.

---

## 2. Autenticação e segurança

| Item | Como funciona |
|---|---|
| Senha | `password_hash()` no cadastro; `password_verify()` no login |
| Sessão | `$_SESSION['user']` após login válido |
| Proteção | `Auth::requireLogin()` em todas as páginas do painel |
| CSRF | Token em todo formulário e exclusão (`hash_equals`) |
| SQL | Prepared statements (PDO) em todas as consultas |
| Saída | `e()` = `htmlspecialchars()` contra XSS |
| Credenciais | `database.php` e `connection.php` fora do Git (`.gitignore`) |

O cliente **não faz login**: no checkout ele informa nome e telefone e o sistema
reaproveita o cadastro pelo telefone.

---

## 3. Regras de negócio implementadas no back-end

### Produtos e categorias (CRUD completo)

- Produto: criar, listar, editar, excluir; imagem por upload **ou** URL
- Categoria: criar, listar, editar, excluir
- Exclusão bloqueada se houver vínculos (`RESTRICT` no banco + verificação no model)

### Pedidos

- Carrinho em sessão PHP (sem tabela própria)
- Checkout cria `clientes` + `pedidos` + `pedidos_itens`
- Total calculado a partir dos itens
- Status alterável pelo painel: `recebido → em_preparo → pronto → entregue`

### Estoque

- Cada pedido gera movimentações de `saida` e baixa o estoque
- Cada entrada/saída manual gera registro em `movimentacoes_estoque`
- Tudo em **transação** com `SELECT ... FOR UPDATE`
- Movimentação de pedido do cliente fica com `usuario_id = NULL`
- Nunca permite estoque negativo

---

## 4. Banco de dados

- **7 tabelas**, **6 chaves estrangeiras**, engine InnoDB
- Charset `utf8mb4`
- DDL/DML/DQL, migrations e dump em `scripts/`
- Dicionário de dados, schema, MER/DER em `documentacao/`

### Integridade referencial

| FK | Regra |
|---|---|
| `produtos.categoria_id → categorias.id` | RESTRICT (não exclui categoria com produtos) |
| `pedidos.cliente_id → clientes.id` | RESTRICT |
| `pedidos_itens.pedido_id → pedidos.id` | CASCADE (apaga itens com o pedido) |
| `pedidos_itens.produto_id → produtos.id` | RESTRICT |
| `movimentacoes_estoque.produto_id → produtos.id` | RESTRICT |
| `movimentacoes_estoque.usuario_id → users.id` | RESTRICT (aceita NULL) |

### Transação de pedido (exemplo)

```php
$pdo->beginTransaction();
// SELECT ... FOR UPDATE no produto (trava Concurrency)
// INSERT pedidos, INSERT pedidos_itens
// UPDATE produtos SET estoque = estoque - quantidade
// INSERT movimentacoes_estoque (usuario_id NULL)
$pdo->commit();
```

---

## 5. Como executar os scripts

```powershell
# Estrutura + dados iniciais
C:\xampp\mysql\bin\mysql.exe -u root < scripts\ddl.sql
C:\xampp\mysql\bin\mysql.exe -u root < scripts\dml.sql

# Consultas de exemplo
C:\xampp\mysql\bin\mysql.exe -u root < scripts\dql.sql

# Restaurar dump completo
C:\xampp\mysql\bin\mysql.exe -u root < scripts\dump\kombi_coffee_dump.sql
```

Pelo phpMyAdmin: aba **Importar** → escolher o arquivo `.sql` → **Importar**.

---

## 6. Credenciais de teste

| Perfil | E-mail | Senha |
|---|---|---|
| Admin | `admin@kombicoffee.com` | `admin123` |
| Funcionário | `funcionario@kombicoffee.com` | `func123` |

> As senhas no `dml.sql` e no dump são hashes bcrypt gerados por `password_hash()`.
