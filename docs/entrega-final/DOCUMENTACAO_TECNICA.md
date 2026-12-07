# Documentação técnica — Front-end, Back-end e banco de dados

## Visão geral

O KOMBI Coffee é uma aplicação web PHP servida pelo Apache. As páginas do front-end recebem ações do usuário, os modelos e serviços PHP executam as regras e o PDO acessa o banco MySQL/MariaDB `kombi_coffee`.

```text
Navegador
   │ solicita páginas e envia formulários HTTP
   ▼
frontend/ — páginas públicas e administrativas
   │ chama serviços e modelos PHP
   ▼
backend/ — validação, autenticação, carrinho e persistência PDO
   │ SQL preparado e transações
   ▼
database/ — MySQL/MariaDB
```

## Front-end

As páginas públicas ficam em `frontend/`: `index.php` apresenta a home, `pages/cardapio.php` lista itens, `pages/carrinho.php` mantém a sacola, `pages/checkout.php` recebe os dados da compra e `pages/pedido-confirmado.php` mostra a confirmação. O carrinho usa a sessão PHP, sem exigir conta do cliente.

O painel fica em `frontend/pages/admin/`. As páginas cobrem Dashboard, produtos, categorias, estoque, pedidos, detalhe e atualização de status. Os formulários enviam dados ao servidor via métodos HTTP, em geral POST, e exibem mensagens de resultado.

Os estilos e imagens estão nas pastas `frontend/assets/`, `frontend/css/` e `assets/`. A home usa a paleta da marca e Poppins; a página do cardápio carrega Rubik; o painel carrega Poppins. Assim, a família tipográfica não é única em todas as páginas.

## Back-end

`backend/config/bootstrap.php` inicia a sessão, carrega as configurações locais de banco, abre a conexão PDO e importa classes. O acesso local depende dos arquivos `connection.php` e `database.php`, criados a partir de `connection.example.php` e `database.example.php`; os arquivos locais não devem ser enviados ao Git.

### Serviços

- `Auth`: confere hash de senha, cria a sessão e protege páginas que exigem login.
- `Carrinho`: adiciona, diminui, remove e lista itens armazenados na sessão.

### Modelos

- `User`: consulta e atualiza informações de autenticação.
- `Produto`: consulta, cadastra, atualiza, exclui e lista produtos e itens com estoque baixo.
- `Categoria`: operações de categoria e contagem de produtos relacionados.
- `Cliente`: localiza cliente pelo telefone e cria ou reutiliza cadastro.
- `Pedido`: grava pedidos e itens, consulta pedidos e altera status.
- `MovimentoEstoque`: registra entrada/saída e atualiza o saldo.
- `SolicitacaoFranquia`: registra e administra pedidos de contato da franquia.

O checkout valida nome, telefone, token de sessão e disponibilidade dos itens. A criação do pedido usa transação: pedido, itens, atualização dos saldos e histórico de movimentações são confirmados juntos ou revertidos em caso de erro. As consultas variáveis dos modelos usam parâmetros preparados.

## Banco de dados

O banco é `kombi_coffee`, criado por `database/database.sql`. O modelo relacional contém:

| Tabela | Finalidade |
|---|---|
| `users` | Funcionários e administradores do painel. |
| `categorias` | Agrupamento de produtos. |
| `produtos` | Catálogo, preço, imagem, status e saldo de estoque. |
| `clientes` | Dados de contato para identificar pedidos. |
| `pedidos` | Cabeçalho, cliente, total e status. |
| `pedidos_itens` | Produtos, quantidades e preço registrado no pedido. |
| `movimentacoes_estoque` | Histórico de entradas e saídas. |
| `solicitacoes_franquia` | Formulários de interesse em franquia. |

O relacionamento detalhado e o resumo do dicionário de dados ficam em [`../database-diagram.md`](../database-diagram.md). A estrutura mais atual também pode depender das migrações em `database/migrations/`. Antes da apresentação, confirme que elas foram aplicadas ao banco usado.

## Instalação resumida

1. Instale XAMPP com Apache, PHP e MySQL/MariaDB.
2. Coloque o repositório em `C:\xampp\htdocs\kombi-coffee-git` e inicie Apache e MySQL.
3. No phpMyAdmin, importe `database/database.sql` para criar `kombi_coffee` e os dados iniciais de demonstração.
4. Aplique, uma única vez e na ordem cronológica, as migrações ainda não aplicadas em `database/migrations/`.
5. Copie os arquivos de configuração `.example.php` para `connection.php` e `database.php`, informe host, porta, nome `kombi_coffee`, usuário e senha locais. Não versione esses arquivos.
6. Acesse `http://localhost/kombi-coffee-git/frontend/`.

As telas de instalação/execução e as credenciais de demonstração devem ser conferidas no ambiente local antes de compartilhar o README. Não use credenciais de demonstração em um servidor público.

## Limitações documentadas

- O status `cancelado` não dispara reposição automática de estoque no código consultado.
- A equipe deve confirmar o uso real do fluxo em outra instalação antes de afirmar compatibilidade além do ambiente XAMPP/PHP/MySQL testado.
- A tabela de solicitações de franquia depende da migração `2026-12-06-solicitacoes-franquia.sql` em bancos que já existiam antes dela.
