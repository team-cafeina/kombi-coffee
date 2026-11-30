# Evidências de funcionamento do CRUD — Kombi Coffee

Projeto: **Kombi Coffee** (PHP + MySQL)
Repositório: https://github.com/team-cafeina/kombi-coffee

## Requisito

> As operações devem estar funcionando e integradas ao banco de dados.
> É necessário demonstrar que inclusão, consulta, alteração e exclusão
> estão funcionando corretamente e persistindo as informações no banco.

## O que foi testado

Entidade de CRUD completo usada na demonstração: **`produtos`**
(exigência do professor: "CRUD completo de uma entidade", atendida — e
repetida também em `categorias`, como extra).

O teste foi executado **pela interface real do painel administrativo**
(com sessão de admin + token CSRF, igual a um usuário fazendo pela tela),
e o resultado foi conferido **diretamente no MySQL** com `SELECT`.

Produto de teste: `PRODUTO TESTE CRUD EVIDENCIA`, SKU `TESTE-CRUD-001`.
Os dados de teste foram removidos ao final (total voltou a 6).

## Evidência 1 — transcrição completa

Arquivo: [evidencias-crud.txt](evidencias-crud.txt)

```
ESTADO INICIAL: 6 produtos

CREATE (Inserir)
  POST admin/produto-form.php  nome=... sku=TESTE-CRUD-001 preco_venda=9.99 estoque=10
  HTTP 302 -> salvo
  MySQL: id=10 PRODUTO TESTE CRUD EVIDENCIA TESTE-CRUD-001 9.99 3.00 10 disponivel

READ (Consultar)
  aparece na listagem admin/produtos.php ......... True
  aparece no cardápio público .................... True
  consulta individual produto-form.php?id=10 ..... True
  total apos o cadastro: 7

UPDATE (Atualizar)
  POST admin/produto-form.php?id=10  preco_venda=12.50 estoque=20
  HTTP 302
  MySQL: id=10 PRODUTO TESTE CRUD EVIDENCIA 12.50 20   <- valores novos persistidos

DELETE (Excluir)
  POST admin/produto-excluir.php id=10
  HTTP 302
  MySQL: registros com id=10: 0 ; registros com sku='TESTE-CRUD-001': 0
  some da listagem admin/produtos.php ............ True
  total ao final: 6 (igual ao inicial)
```

## Evidência 2 — print de tela

- [print-cardapio.jpeg](print-cardapio.jpeg) — cardápio público carregando os produtos do banco.

## Como reproduzir (screenshots passo a passo)

Requer Apache + MySQL (XAMPP) e banco `kombi_coffee` importado de
`database/database.sql`.

Login no painel: `http://localhost/cafeteria-americana/frontend/pages/login.php`
- admin: `admin@kombicoffee.com` / `admin123`
- funcionário: `funcionario@kombicoffee.com` / `func123`

### CREATE (Inserir)
1. Painel -> **Produtos** -> **+ Novo produto**
2. Preencher nome, SKU, categoria, preço, estoque, status e (opcional) imagem
3. **Salvar** — aparece a mensagem "Produto cadastrado com sucesso"
4. Evidência no banco:
```sql
SELECT * FROM produtos WHERE sku = 'TESTE-CRUD-001';
```
a linha existe.

### READ (Consultar)
1. **Produtos** lista todos os registros; buscar/filtrar por status
2. **Editar** abre `produto-form.php?id=N` com os dados preenchidos
3. Evidência no banco: `SELECT * FROM produtos;`

### UPDATE (Atualizar)
1. **Editar** um produto, alterar preço/estoque/qualquer campo
2. **Salvar** — aparece "Produto atualizado com sucesso"
3. Evidência no banco: `SELECT * FROM produtos WHERE id = N;`
mostra os valores **novos**.

### DELETE (Excluir)
1. **Excluir** um produto (com confirmação no navegador)
2. Aparece "Produto excluído com sucesso"; item some da lista
3. Evidência no banco: `SELECT COUNT(*) FROM produtos WHERE id = N;`
retorna **0**.

> Proteção: produto que já está em algum pedido não pode ser excluído
> ("vinculado a um pedido"), para não quebrar o histórico.

## CRUD de Categorias (extra)

Mesmas 4 operações em **Painel -> Categorias**, com proteção de integridade:
categoria com produtos vinculados não pode ser excluída.

## Segurança (vale para todas as operações)

- Login com `password_hash()` / `password_verify()` + sessão PHP
- Páginas do painel protegidas (`Auth::requireLogin`)
- Token **CSRF** em todos os formulários e exclusões
- Prepared statements (PDO) — sem SQL injection
- Ordens de pedido usam **transação** com `SELECT ... FOR UPDATE` no estoque
