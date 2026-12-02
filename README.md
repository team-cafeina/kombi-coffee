# ☕ KOMBI Coffee — Transformação Digital e Operacional

Projeto Integrador desenvolvido com **PHP puro, MySQL, phpMyAdmin, HTML, CSS, JavaScript, Bootstrap, XAMPP, Git e GitHub**.

O projeto moderniza as operações da cafeteria **KOMBI Coffee**, saindo de um modelo 100% analógico (papel, post-its e atendimento exclusivo no caixa) para um ecossistema digital integrado, mantendo a essência, o acolhimento e a identidade visual da marca.

> Este repositório foi criado a partir do repositório-base da disciplina e agora representa o projeto da equipe **Team Cafeína**.

---
## Equipe

| Integrante | GitHub | Responsabilidade principal |
|---|---|---|
| Keven Mendonça | Keuww7 | Back-end Lead |
| Melyssa Aguiar | asylemw | Front-end Lead |
| Isabel Yuki | isabelyagama | Design Lead |
| Guilherme Gomes | Guilherme10OK | Project Management Lead |
---
## Links do Projeto

- 🎨 **Figma:** [Manual de Identidade Visual](https://www.figma.com/design/G4ler28A4wUx2lvPXFVH4t/Sem-t%C3%ADtulo?node-id=0-1&t=sx8cJzA542OYGBRw-1)
- 📋 **Board de tarefas:** [Trello — Team Cafeína](https://trello.com/b/weNEFnFh/team-cafeina)
- 🐙 **GitHub Organization:** [team-cafeina](https://github.com/team-cafeina)
- 📦 **Repositório:** [kombi-coffee](https://github.com/team-cafeina/kombi-coffee)
- 📚 **Notion — KOMBI Coffee:** [Página do projeto](https://app.notion.com/p/KOMBI-Coffee-3c33371c7b858035a35dffe18ee8199c)
- 📑 **Notion — Requisitos:** [Requisitos, Stakeholders, Riscos, Aceite e Ferramentas](https://app.notion.com/p/Requisitos-KOMBI-Coffee-Stakeholders-Riscos-Aceite-e-Ferramentas-036ba177c3304e85b836ac1bba02710e)

## Fluxo inicial no GitHub

2. **Organization** [`team-cafeina`](https://github.com/team-cafeina).
3. **Integrantes e professor** (`@USUARIO_DO_PROFESSOR`) convidados para a Organization.
4. **Fork** do repositório-base para a Organization, mantido **público**, com o nome real da aplicação: `kombi-coffee`.
5. **Clone** dentro da pasta `htdocs` do XAMPP:

```bash
cd C:\xampp\htdocs
git clone https://github.com/team-cafeina/kombi-coffee.git
cd kombi-coffee
git remote -v
```

O `origin` deve apontar para o repositório da Organization da equipe.

---

## Ambiente de desenvolvimento — XAMPP

O projeto roda localmente com:

- **Apache** — servidor local;
- **PHP** — back-end;
- **MySQL** — banco de dados;
- **phpMyAdmin** — administração do banco.

### Executando o projeto

1. Abra o **XAMPP Control Panel**;
2. Inicie **Apache** e **MySQL**;
3. Confirme que o repositório está em `C:\xampp\htdocs`;
4. Acesse no navegador: `http://localhost/kombi-coffee/`

O `index.php` da raiz redireciona para a aplicação em `frontend/`.

### Acessando o phpMyAdmin

`http://localhost/phpmyadmin`

O arquivo inicial do banco está em `database/database.sql`.

---

## ATIVIDADE 01 — Definição do Projeto

### 1. Formação da equipe

**Equipe:** Team Cafeína

| Integrante | GitHub | Responsabilidade principal |
|---|---|---|
| Keven Mendonça | [Keuww7](https://github.com/Keuww7) | Back-end Lead |
| Melyssa Aguiar | [asylemw](https://github.com/asylemw) | Front-end Lead |
| Isabel Yuki | [isabelyagama](https://github.com/isabelyagama) | Design Lead |
| Guilherme Gomes | [Guilherme10OK](https://github.com/Guilherme10OK) | Project Management Lead |

Os papéis indicam a responsabilidade principal. Todos colaboram no desenvolvimento.

### 2. Segmento

Cafeteria (alimentação e atendimento), com cardápio digital, venda de produtos da marca e gestão de estoque.

### 3. Definição da solução

| Item | Descrição |
|---|---|
| **Nome da aplicação** | KOMBI Coffee |
| **Cliente** | KOMBI Coffee |
| **Segmento** | Cafeteria |
| **Documento** | Escopo do Projeto v1.0 |
| **Metodologia de implantação** | Adoção Gradual (Piloto A/B) |
| **Foco operacional** | Cardápio Digital, E-commerce de Produtos e Gestão de Estoque |

#### Problema que será resolvido

A operação atual é analógica e apresenta gargalos:

- **Perda de comandas:** pedidos em papel geram erros e prejuízo financeiro.
- **Lentidão no atendimento:** filas no caixa em horários de pico.
- **Descontrole de estoque:** falta de registro exato de entradas, saídas e desperdícios.
- **Alcance limitado:** produtos da marca restritos aos clientes que visitam a loja física.

**Ferramentas atuais a serem substituídas/integradas:** papel, caneta, post-it, cardápio físico e atendimento exclusivo no caixa.

#### Público-alvo

- **Clientes presenciais:** acessam o cardápio via QR Code, fazem pedidos e, opcionalmente, pagam pelo celular.
- **Clientes do e-commerce:** compram produtos da marca, escolhem a retirada e acompanham o status.
- **Equipe interna da KOMBI Coffee:** gestora, caixa/atendimento, produção (cozinha/bar), estoque/compras e marketing.

#### Objetivo principal

Modernizar e estruturar as operações da cafeteria em um ecossistema digital integrado, resolvendo os gargalos de atendimento, estoque e alcance de vendas, sem perder o acolhimento e a identidade da marca.

#### Diretrizes e comportamentos

1. **Flexibilidade do cardápio ao vivo:** ativar/desativar itens esgotados ou registrar substituições de insumos com 1 clique, evitando perda de vendas.
2. **Foco no relacionamento e acolhimento:** sugestão de pedidos frequentes e recados personalizados no cardápio digital, preservando o carinho no atendimento.

#### Funcionalidades iniciais previstas

**Módulo A — Cardápio Digital & Atendimento na Mesa**

- **Menu via QR Code dinâmico:** acesso pelo smartphone, sem baixar aplicativo, com fotos de alta qualidade, descrição de ingredientes e preços.
- **Comanda digital integrada:** o pedido feito na mesa é enviado automaticamente para a produção (cozinha/bar), eliminando perdas de comandas.
- **Modo Ajuste Rápido (Improviso):** painel interno para pausar produtos esgotados ou alterar acompanhamentos instantaneamente.

**Módulo B — E-commerce de Produtos da Marca**

- **Vitrine e catálogo online:** fotos conceituais, storytelling da marca e especificações (cafés em grão, canecas, camisetas e acessórios).
- **Retirada na loja (Click & Collect):** compra online com retirada na cafeteria física.

**Módulo C — Controle de Estoque & Métricas Inteligentes (ERP Leve)**

- **Baixa automática por venda:** baixa em tempo real a cada pedido, pelo cardápio digital ou pelo e-commerce.
- **Alertas de estoque mínimo:** notificações quando insumos essenciais (grãos, leites, embalagens) atingirem o limite de segurança.
- **Dashboard de métricas operacionais:** horários de pico, produtos mais vendidos, curva ABC de estoque e controle de desperdícios.

#### Metas e KPIs

| Meta | Indicador |
|---|---|
| Redução no tempo médio de atendimento | Reduzir em até **40%** o tempo total do pedido até a entrega |
| Perda de comandas | Reduzir para **0%** o extravio de pedidos |
| Novas vendas digitais | Aumentar em **25%** o faturamento da marca pela loja online no primeiro semestre |

### 4. Identidade Visual no Figma

O Manual de Identidade Visual contém:

- Logo principal;
- Versão reduzida/símbolo;
- Paleta de cores com códigos HEX;
- Tipografia para títulos e textos;
- Aplicação em fundo claro e escuro;
- Botão principal e secundário;
- Campo de formulário;
- Card;
- Menu/Navbar;
- Mensagens de sucesso e erro.

🎨 [Acessar no Figma](https://www.figma.com/design/G4ler28A4wUx2lvPXFVH4t/Sem-t%C3%ADtulo?node-id=0-1&t=sx8cJzA542OYGBRw-1)

### 5. Gestão das tarefas

Board no Trello: [Team Cafeína](https://trello.com/b/weNEFnFh/team-cafeina)

Fluxo mínimo:

```
Backlog → Doing → Done
             ↓
          Blocking
```

Cada tarefa possui, sempre que aplicável: título, descrição, responsável, critérios de aceite, prazo e checklist.

---

## Requisitos

### Autenticação

- Tela de login;
- Usuários armazenados no MySQL;
- Senhas armazenadas com `password_hash()`;
- Validação com `password_verify()`;
- Sessão PHP para manter a autenticação.

### Área administrativa

Protegida e acessível apenas para usuários autorizados: `/frontend/pages/admin/`

### Banco de dados

- MySQL gerenciado via phpMyAdmin;
- Pelo menos duas entidades relacionadas;
- Chaves primárias e chaves estrangeiras quando aplicável.

### CRUD

Pelo menos uma entidade principal com **Create, Read, Update e Delete**.

### Interface

Funcional, navegável, organizada, consistente com o Figma e responsiva dentro do escopo definido pela equipe.

---


## Documentação do projeto

### Stakeholders

**Internos (KOMBI Coffee)**

- **Dona/gestora (empreendedora):** patrocinadora, define prioridades, aprova entregas e mudanças de processo.
- **Equipe do caixa/atendimento:** operação no salão e no caixa, fechamento e suporte ao cliente.
- **Equipe de produção (cozinha/bar):** recebe pedidos, organiza a fila de preparo e atualiza status.
- **Responsável por estoque/compras** (pode ser a própria dona): cadastra insumos, define mínimos e acompanha perdas.
- **Marketing/brand** (interno ou terceirizado): conteúdo do e-commerce (fotos, storytelling), campanhas e divulgação.

**Externos**

- **Clientes presenciais:** acessam o cardápio via QR, fazem pedidos e, opcionalmente, pagam pelo celular.
- **Clientes do e-commerce:** compram produtos, escolhem a retirada e acompanham o status.

### Requisitos Funcionais (RF)

| ID | Requisito | Descrição |
|---|---|---|
| RF01 | Cardápio via QR | Gerar/gerenciar QR Codes por mesa (ou por área) e abrir o menu no celular. |
| RF02 | Catálogo de itens | Cadastrar itens com nome, descrição, foto, preço e categoria; exibir itens e categorias no cardápio digital. |
| RF03 | Pedido na mesa (comanda digital) | Cliente seleciona itens, adiciona observações e envia o pedido; o sistema registra mesa, horário e itens e envia para a produção. |
| RF04 | Painel de produção | Exibir pedidos por status (recebido → em preparo → pronto) e permitir a atualização de status. |
| RF05 | E-commerce | Vitrine/catálogo online, carrinho e checkout, pagamento Pix/Cartão/Boleto, entrega e/ou retirada na loja. |
| RF06 | Estoque | Cadastro de insumos (entradas/saídas, mínimo), fichas técnicas (item → insumos e quantidades) e baixa automática por venda. |
| RF07 | Alertas | Notificar quando o estoque mínimo for atingido. |
| RF08 | Métricas/Dashboard | Relatórios de horários de pico, itens mais vendidos, curva ABC (se aplicável) e desperdícios. |

### Requisitos Não Funcionais (RNF)

| ID | Requisito | Descrição |
|---|---|---|
| RNF01 | Confiabilidade | O pedido deve ter confirmação de envio/recebimento e não pode "sumir". |
| RNF02 | Acessibilidade (recomendado) | Contraste, tipografia legível, áreas de toque adequadas e linguagem simples. |

### Regras de Negócio (RN)

| ID | Regra | Descrição |
|---|---|---|
| RN01 | Adoção gradual | Implementar primeiro em 3 a 5 mesas (piloto A/B) antes do lançamento total. |
| RN03 | Item esgotado | Item esgotado fica indisponível no cardápio e não pode ser pedido. |
| RN04 | Observações | Opcionais, devem acompanhar o pedido até a produção. |
| RN05 | Baixa de estoque | Venda confirmada baixa o estoque. |
| RN07 | Click & Collect | A retirada na loja deve ter status e instruções (prazo, local de retirada). |

### Riscos e mitigação

| # | Risco | Mitigação |
|---|---|---|
| 1 | Resistência da equipe às novas ferramentas | Treinamento prático, foco em simplificação e envolvimento da equipe no piloto. |
| 2 | Cadastro inicial incompleto (produtos, fotos, fichas técnicas) | Fase 1 dedicada a mapeamento + checklist de dados mínimos por item. |
| 3 | Preços inconsistentes entre canais | Fonte única de cadastro + revisão/aprovação antes de publicar. |

### Critérios de aceite (Definition of Done)


**Módulo A — E-commerce**

- [ ] Carrinho e checkout funcionando.


**Projeto (geral)**

- [ ] Treinamento concluído e material de apoio rápido disponível.
- [ ] Fluxos principais documentados (mínimo para operação).
- [ ] Ajustes do piloto aplicados antes do lançamento total.

### Ferramentas

| Ferramenta | Uso |
|---|---|
| Trello | Gestão de tarefas |
| Figma | Identidade visual e protótipos |
| XAMPP | Ambiente local (Apache, PHP, MySQL, phpMyAdmin) |
| GitHub | Versionamento e colaboração |
| VSCode | Editor de código |

---

## Regras importantes

- Não realizar desenvolvimento diretamente na `main`;
- Não versionar senhas ou credenciais;
- Não remover o histórico de commits da equipe;
- Utilizar Issues para organizar implementações;
- Utilizar Pull Requests para integrar mudanças;
- Atualizar o README conforme o projeto evoluir;
- Manter o repositório público durante a disciplina;
- Todos os integrantes devem participar dos commits e revisões.

---

## Primeiro teste

Depois de clonar o projeto dentro do `htdocs`, acesse:

`http://localhost/kombi-coffee/`

Se a página inicial aparecer, o ambiente básico está funcionando.
