# Requisitos e regras de negócio — KOMBI Coffee

**Projeto:** KOMBI Coffee — experiência digital de cafeteria  
**Equipe:** Team Cafeína  
**Tecnologias:** PHP, MySQL/MariaDB, HTML, CSS, JavaScript, Bootstrap, Tailwind CSS e XAMPP.

## Objetivo

Digitalizar o cardápio e os pedidos dos clientes e oferecer à equipe da cafeteria um painel para manter o catálogo, controlar o estoque e acompanhar o preparo dos pedidos.

## Atores

- **Cliente:** navega pelo cardápio sem criar conta, seleciona produtos e informa os dados obrigatórios para enviar o pedido.
- **Administrador/funcionário:** entra no painel para administrar produtos, categorias, estoque e pedidos.
- **Cozinha:** acompanha o conteúdo e o status dos pedidos recebidos pelo painel.

## Requisitos funcionais

| ID | Requisito |
|---|---|
| RF-01 | O sistema deve listar produtos e categorias no cardápio público. |
| RF-02 | O sistema deve exibir no cardápio público somente produtos com status `disponivel`. |
| RF-03 | O cliente deve poder adicionar produtos à sacola, alterar quantidades e remover itens. |
| RF-04 | O sistema deve validar a disponibilidade e a quantidade em estoque antes de aceitar o pedido. |
| RF-05 | O checkout deve exigir nome e telefone; e-mail, endereço e observações são opcionais. |
| RF-06 | Ao concluir, o sistema deve salvar ou localizar o cliente pelo telefone e persistir o pedido e seus itens. |
| RF-07 | Ao gravar um pedido, o sistema deve baixar do estoque a quantidade solicitada e registrar a movimentação de saída. |
| RF-08 | O sistema deve exibir uma confirmação após a finalização do pedido. |
| RF-09 | O painel deve permitir cadastrar, consultar, editar e excluir produtos. |
| RF-10 | O painel deve permitir cadastrar, consultar, editar e excluir categorias, impedindo excluir categoria que ainda tenha produtos vinculados. |
| RF-11 | O painel deve apresentar indicadores de estoque e itens abaixo do estoque mínimo. |
| RF-12 | O painel deve registrar entradas e saídas manuais de estoque e exibir as movimentações recentes. |
| RF-13 | O painel deve listar pedidos e permitir consultar os itens, os dados do cliente e o total. |
| RF-14 | O painel deve permitir atualizar o status do pedido entre recebido, em preparo, pronto, entregue e cancelado. |
| RF-15 | O formulário público de interesse em franquia deve registrar nome, e-mail e mensagem e permitir à equipe atualizar o status ou excluir a solicitação. |

## Requisitos não funcionais

| ID | Requisito |
|---|---|
| RNF-01 | A aplicação deve funcionar em navegador web com Apache, PHP e MySQL/MariaDB configurados. |
| RNF-02 | O acesso ao painel deve exigir sessão autenticada. |
| RNF-03 | Formulários de alteração devem validar os dados no servidor e usar token CSRF quando implementado na tela. |
| RNF-04 | A aplicação deve usar consultas preparadas para os dados variáveis enviados ao banco. |
| RNF-05 | O saldo de estoque não pode ser reduzido para valor negativo. |
| RNF-06 | O layout deve manter identidade visual e ser compreensível em tamanhos de tela compatíveis com as páginas desenvolvidas. |
| RNF-07 | Credenciais devem permanecer em configuração local fora do controle de versão; dados de demonstração devem ser fictícios. |
| RNF-08 | Código, scripts e documentos devem estar organizados no repositório para instalação e consulta pela equipe e pelo professor. |

## Regras de negócio

| ID | Regra |
|---|---|
| RN-01 | Nome e telefone são obrigatórios para finalizar um pedido; o sistema impede continuar quando qualquer um está vazio. |
| RN-02 | O cliente não precisa criar conta nem senha para comprar pelo cardápio. |
| RN-03 | O telefone é usado para localizar um cadastro de cliente existente ou criar um novo registro. |
| RN-04 | O carrinho é mantido na sessão do navegador até a confirmação ou remoção dos itens. |
| RN-05 | O preço gravado em cada item do pedido é o preço vigente no momento da compra. |
| RN-06 | A gravação do pedido, seus itens e a baixa de estoque ocorre em uma transação; em caso de erro, a transação é revertida. |
| RN-07 | Uma saída manual ou de pedido deve ser positiva e não pode superar o saldo disponível. |
| RN-08 | Uma movimentação aceita somente os tipos `entrada` ou `saida` e atualiza o saldo do produto com seu registro histórico. |
| RN-09 | Produtos com estoque igual ou abaixo do mínimo são sinalizados pelo painel. |
| RN-10 | Categorias e produtos relacionados não são removidos de forma que viole as chaves estrangeiras. |
| RN-11 | A atualização do status do pedido altera o status persistido. O código consultado não devolve automaticamente ao estoque os itens de pedidos cancelados. |
| RN-12 | A equipe deve aplicar as migrações necessárias no banco local antes de usar funcionalidades que dependem de tabelas novas. |

## Fluxos principais

### Compra do cliente

Cardápio → detalhes ou seleção do produto → sacola → checkout com nome e telefone → pedido confirmado. O backend persiste o pedido e os itens, registra a saída de estoque e a movimentação.

### Operação administrativa

Login → Dashboard → Produtos/Categorias/Estoque/Pedidos. O atendente pode consultar um pedido, atualizá-lo e acompanhar o novo status na listagem.

### Limites conhecidos

Não há evidência no código consultado de pagamento online, conta de cliente, atualização em tempo real para a cozinha ou devolução automática do estoque ao cancelar. Essas capacidades não devem ser apresentadas como implementadas.
