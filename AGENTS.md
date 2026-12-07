# KOMBI Coffee — plano e orientações do projeto

Este arquivo reúne o PRD, as decisões técnicas (TECH) e as tarefas (TASKS) solicitados para a entrega final do Projeto Integrador II. Consulte também `README.md` e `docs/entrega-final/`.

## PRD — Product Requirements Document

### Problema e objetivo

A KOMBI Coffee precisa digitalizar parte do atendimento e da operação da cafeteria. O sistema oferece um cardápio digital para clientes e uma área administrativa para manter produtos, categorias, estoque e pedidos.

### Usuários

- Cliente: consulta o cardápio, monta uma sacola e finaliza o pedido informando nome e telefone.
- Administrador ou funcionário: acessa o painel autenticado e acompanha o catálogo, o estoque e os pedidos.
- Equipe da cozinha: consulta os pedidos recebidos e seu andamento pelo fluxo administrativo.

### Requisitos principais

1. Listar no cardápio público apenas produtos disponíveis.
2. Permitir adicionar, ajustar e remover produtos da sacola mantida na sessão.
3. Solicitar nome e telefone para concluir um pedido; esses campos são obrigatórios.
4. Persistir cliente, pedido e itens no banco e registrar a saída de estoque associada ao pedido.
5. Permitir ao painel cadastrar, consultar, editar e excluir produtos e categorias, respeitando os relacionamentos do banco.
6. Permitir registrar entradas e saídas de estoque e impedir saldo negativo.
7. Permitir consultar pedidos, seus itens e dados de contato, além de atualizar o status.
8. Permitir enviar e administrar solicitações de interesse em franquia.

### Fora do escopo confirmado

Não há evidência no código consultado de gateway de pagamento, conta para clientes, integração com WhatsApp, atualização em tempo real da cozinha ou cancelamento com devolução automática do estoque. Não apresentar essas funções como existentes.

## TECH — decisões e arquitetura

- Aplicação web em PHP, servida localmente pelo Apache do XAMPP.
- Persistência relacional em MySQL/MariaDB, acessada pelo PHP Data Objects (PDO).
- HTML, CSS, JavaScript, Bootstrap e Tailwind CSS são usados nas interfaces públicas e administrativas.
- `backend/config/bootstrap.php` inicia a sessão, carrega as configurações locais e importa modelos e serviços.
- `backend/models/` concentra operações de persistência para usuários, produtos, categorias, clientes, pedidos, estoque e solicitações de franquia.
- `backend/services/` concentra autenticação e carrinho de sessão.
- `frontend/pages/` contém cardápio, sacola, checkout, confirmação e telas administrativas.
- `database/database.sql` cria o banco `kombi_coffee`, as tabelas e dados iniciais de demonstração. Alterações incrementais ficam em `database/migrations/`.
- Credenciais locais ficam em `backend/config/connection.php` e `backend/config/database.php`; esses arquivos não devem ser publicados. Use os exemplos versionados para configurar outra máquina.
- A criação do pedido usa transação para persistir cabeçalho, itens, baixa de estoque e histórico de movimentação em conjunto.
- Consultas de escrita usam parâmetros preparados; formulários protegidos incluem token CSRF. O projeto não deve incluir credenciais reais ou dados pessoais reais em dumps.

## TASKS — entrega e manutenção

### Concluído / disponível no repositório

- [x] Aplicação PHP com cardápio, sacola, checkout e painel administrativo.
- [x] Modelos de produto, categoria, cliente, pedido e movimentação de estoque.
- [x] Banco versionado e migrações SQL.
- [x] Diagrama ER e resumo do dicionário em `docs/database-diagram.md`.
- [x] Escopo e cronograma organizados em `docs/entrega-final/`.
- [x] Requisitos, manual visual e documentação técnica em `docs/entrega-final/`.

### Antes da apresentação ou publicação

- [ ] Aplicar no banco local cada migração ainda pendente, incluindo `database/migrations/2026-12-06-solicitacoes-franquia.sql` quando a tabela não existir.
- [ ] Confirmar o funcionamento na máquina de apresentação com Apache, PHP e MariaDB/MySQL ativos.
- [ ] Exportar no MySQL Workbench o diagrama final do banco e adicioná-lo aos documentos.
- [ ] Conferir o cronograma, escopo, Figma, links e identificação da equipe.
- [ ] Acrescentar capturas reais da aplicação ao README e validar as instruções de instalação.
- [ ] Cada integrante revisar sua contribuição e apresentar uma parte que conhece.
- [ ] Publicar a divulgação no LinkedIn pela própria equipe e incluir o link no README após a publicação.
- [ ] Fazer commit e push das alterações revisadas; não versionar credenciais locais nem dados pessoais.

## Limites da evidência

O vídeo de demonstração fornecido pela equipe é uma evidência da execução observada pela equipe. A documentação e a presença dos arquivos no repositório, por si só, não substituem a conferência da aplicação e do banco no ambiente da apresentação.
