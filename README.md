# KOMBI Coffee

Cardápio digital e painel administrativo para apoiar o atendimento e a operação da cafeteria KOMBI Coffee. O cliente pode consultar produtos, montar uma sacola e enviar um pedido; a equipe pode administrar produtos, categorias, estoque e andamento dos pedidos.

![Secao Historia da home KOMBI Coffee](docs/entrega-final/evidencias/home-historia.png)

## Equipe

**Team Cafeína**

| Integrante | GitHub | Área principal |
|---|---|---|
| Keven Mendonça | [@Keuww7](https://github.com/Keuww7) | Back-end |
| Melyssa Aguiar | [@asylemw](https://github.com/asylemw) | Front-end |
| Isabel Yuki | [@isabelyagama](https://github.com/isabelyagama) | Design |
| Guilherme Gomes | [@Guilherme10OK](https://github.com/Guilherme10OK) | Gestão do projeto |

As áreas indicam responsabilidades principais, não autoria exclusiva. Consulte o histórico de commits e tarefas para ver as contribuições registradas.

## Links

- [Projeto no Figma](https://www.figma.com/design/48bGvOMxhYRWMetm6SEJTm/KOMBI-Coffee?node-id=0-1)
- [Repositório da equipe](https://github.com/team-cafeina/kombi-coffee)
- [Organização Team Cafeína](https://github.com/team-cafeina)
- [Board da equipe no Trello](https://trello.com/b/weNEFnFh/team-cafeina)

## Funcionalidades

- Cardápio público com produtos agrupados por categoria.
- Sacola de compras por sessão e checkout com nome e telefone obrigatórios.
- Registro de cliente, pedido e itens no MySQL/MariaDB.
- Baixa e histórico de estoque no mesmo fluxo transacional do pedido.
- Painel para consultar, cadastrar, editar e excluir produtos e categorias.
- Consulta de estoque, alerta de estoque mínimo e registro de entradas/saídas.
- Consulta de pedidos e atualização do status para recebido, em preparo, pronto, entregue ou cancelado.
- Formulário de interesse em franquia e tela administrativa das solicitações.

O projeto não possui pagamento online nem atualização em tempo real da cozinha. Cancelar um pedido altera seu status; o código atual não repõe automaticamente o estoque.

## Demonstração visual

![Painel administrativo de produtos](docs/entrega-final/evidencias/admin-produtos.png)

O PDF das telas está em [`output/pdf/interfaces-kombi-coffee.pdf`](output/pdf/interfaces-kombi-coffee.pdf). A equipe também preparou uma gravação demonstrando o pedido, a baixa de estoque e a chegada do pedido à área administrativa/cozinha; consulte o arquivo de vídeo da equipe para anexá-lo à apresentação.

## Tecnologias

| Tecnologia | Uso |
|---|---|
| PHP 8 | Páginas, validações e regras de negócio |
| PDO | Acesso parametrizado ao banco |
| MySQL/MariaDB | Persistência relacional |
| HTML, CSS e JavaScript | Interface e interações |
| Bootstrap e Tailwind CSS | Estilos de interface |
| XAMPP | Apache, PHP e banco de dados local |
| Git e GitHub | Versionamento e colaboração |

## Estrutura

```text
frontend/                 páginas públicas e administrativas
backend/models/           consultas e operações de persistência
backend/services/         autenticação e carrinho
backend/config/           exemplos de configuração local
database/database.sql     estrutura e dados fictícios de demonstração
database/migrations/      alterações incrementais do schema
database/scripts/         DDL, DML e DQL separados
docs/                     arquitetura, modelo de dados e materiais da entrega
output/pdf/               documentos PDF gerados para o projeto
```

## Como executar localmente

### Requisitos

- XAMPP com Apache, PHP 8 e MySQL/MariaDB.
- Extensão PDO MySQL habilitada no PHP.

### Instalação

1. Clone o repositório dentro de `C:\xampp\htdocs`:

   ```bash
   git clone https://github.com/team-cafeina/kombi-coffee.git kombi-coffee-git
   ```

2. Inicie **Apache** e **MySQL** no XAMPP.
3. Abra `http://localhost/phpmyadmin`, importe `database/database.sql` e confirme a criação de `kombi_coffee` com tabelas e dados de demonstração.
4. Copie `backend/config/database.example.php` para `backend/config/database.php`. Ajuste host, porta, banco, usuário e senha locais. O banco padrão do projeto é `kombi_coffee`.
5. Copie `backend/config/connection.example.php` para `backend/config/connection.php`. Ele carrega a configuração local e cria a conexão PDO.
6. Em um banco que já existia, aplique somente as migrações ainda pendentes em `database/migrations/`, em ordem cronológica. Não reimporte o script mestre sobre dados que deseja preservar.
7. Abra `http://localhost/kombi-coffee-git/frontend/`.

Não publique `database.php`, `connection.php`, senhas reais ou dados pessoais. Os dados iniciais do SQL são de demonstração e não devem ser usados como credenciais em ambiente público.

## Documentação da entrega final

- [Materiais organizados](docs/entrega-final/README.md)
- [Escopo em PDF](docs/entrega-final/ESCOPO_DO_PROJETO.pdf)
- [Cronograma em XLSX](docs/entrega-final/CRONOGRAMA_DO_PROJETO.xlsx)
- [Requisitos e regras de negócio](docs/entrega-final/REQUISITOS_E_REGRAS.md)
- [Documentação técnica](docs/entrega-final/DOCUMENTACAO_TECNICA.md)
- [Roteiro da apresentação](docs/entrega-final/ROTEIRO_APRESENTACAO.md)
- [Diagrama ER e dicionário de dados](docs/database-diagram.md)
- [Design Guide / Manual de Identidade Visual](output/pdf/design-guide-kombi-coffee.pdf)
- [Plano PRD, TECH e TASKS](AGENTS.md)

Antes da apresentação, confira o compartilhamento do Figma, aplique migrações pendentes, exporte o diagrama pelo MySQL Workbench, acrescente evidências atuais do sistema e inclua o link da publicação da equipe no LinkedIn após publicá-la.
