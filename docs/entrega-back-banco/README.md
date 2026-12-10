# Entrega — Back-end e Banco de Dados (Kombi Coffee)

Pacote de scripts e documentação da parte de **back-end e banco de dados**.

Repositório: https://github.com/team-cafeina/kombi-coffee

---

## O que está aqui

### 7. Scripts SQL

| Arquivo | Conteúdo |
|---|---|
| `scripts/ddl.sql` | **DDL** — CREATE DATABASE + 7 tabelas + 6 FKs |
| `scripts/dml.sql` | **DML** — INSERTs de usuários, categorias, produtos e clientes |
| `scripts/dql.sql` | **DQL** — 15 consultas SELECT (JOINs, GROUP BY, filtros) |
| `scripts/migrations/001_estrutura_inicial.sql` | Migration 1 — estrutura antes do estoque |
| `scripts/migrations/002_movimentacoes_estoque.sql` | Migration 2 — tabela de movimentações |
| `scripts/migrations/003_dados_iniciais.sql` | Migration 3 — dados de teste |
| `scripts/dump/kombi_coffee_dump.sql` | **Dump** completo do banco (`mysqldump`) |

### 8. Documentação do banco de dados

| Arquivo | Conteúdo |
|---|---|
| `documentacao/schema.md` | **Schema** — tabelas, FKs, regras de integridade |
| `documentacao/dicionario-de-dados.md` | **Dicionário de dados** — 50 campos, tipos e descrição |
| `documentacao/mer-der.md` | **MER e DER** — entidades, atributos e diagrama Mermaid |
| `documentacao/diagrama-mysql-workbench.md` | Roteiro para **exportar o diagrama do MySQL Workbench** (`.mwb` + PNG/PDF) |

### 9. Documentação técnica

| Arquivo | Conteúdo |
|---|---|
| `documentacao/documentacao-tecnica.md` | Estrutura e funcionamento do **back-end** e do **banco** |

> Escopo desta entrega: **somente back-end e banco**, conforme solicitado.
> O front-end está documentado no restante do repositório.

---

## Como usar

1. Instale/abra o XAMPP e dê **Start** em Apache e MySQL
2. Importe `scripts/ddl.sql` e `scripts/dml.sql` pelo phpMyAdmin
   (ou use o dump completo em `scripts/dump/`)
3. Copie `backend/config/connection.example.php` → `connection.php` e
   `backend/config/database.example.php` → `database.php`
4. Acesse `http://localhost/cafeteria-americana/frontend/pages/login.php`

### Credenciais

| Perfil | E-mail | Senha |
|---|---|---|
| Admin | `admin@kombicoffee.com` | `admin123` |
| Funcionário | `funcionario@kombicoffee.com` | `func123` |

---

## Notas

- Para **recriar o banco do zero**, use o `ddl.sql` + `dml.sql` ou o dump.
- `database.php` e `connection.php` **nunca** devem ser versionados (credenciais).
- O diagrama `.mwb` e sua exportação em PNG/PDF devem ser gerados no MySQL
  Workbench seguindo o roteiro em `documentacao/diagrama-mysql-workbench.md`.
