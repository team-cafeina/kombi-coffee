# Diagrama exportado do MySQL Workbench

O MER/DER em formato **Mermaid** está em [`mer-der.md`](mer-der.md). Para entregar
o **diagrama exportado pelo MySQL Workbench**, siga este passo a passo.

## 1. Instalar e abrir

1. Baixar o MySQL Workbench: https://dev.mysql.com/downloads/workbench/
2. Abrir o Workbench (não precisa estar conectado para criar um modelo novo)

## 2. Criar o modelo a partir do banco

1. Menu **Database → Reverse Engineer…**
2. Conexão:
   - Hostname: `localhost`
   - Port: `3306`
   - Username: `root`
   - Password: (vazia, padrão do XAMPP)
3. **Next → Next → Select Schemas → marque `kombi_coffee` → Next → Execute**
4. O Workbench vai listar as **7 tabelas**. Selecione todas e conclua.

> Alternativa sem conexão: **File → Import → SQL Script…** e escolha
> `scripts/ddl.sql` deste pacote.

## 3. Organizar o diagrama

1. Abra a aba **EER Diagram** (ícone de diagrama)
2. Arraste as tabelas e posicione para mostrar as 6 relações
3. Clique em uma relação (linha) e marque **Show Cardinality** para exibir 1:N
4. Ajuste o zoom e salve o modelo: **File → Save Model As…** → `kombi_coffee.mwb`

## 4. Exportar a imagem (o que o professor pede)

1. Com o diagrama aberto: **File → Export → Export as PNG…** (ou PDF/SVG)
2. Escolha o destino e salve como, por exemplo:

```
docs/entrega-back-banco/documentacao/diagrama-workbench.png
```

3. Anexe esse arquivo na entrega, junto com o `.mwb`

## 5. Conferência

O diagrama exportado deve mostrar:

- ✅ 7 tabelas: `users`, `categorias`, `produtos`, `clientes`, `pedidos`,
  `pedidos_itens`, `movimentacoes_estoque`
- ✅ 6 linhas de relacionamento (FKs)
- ✅ Chaves primárias marcadas (PK) e estrangeiras (FK)

## Observação

O arquivo `.mwb` e a imagem exportada são gerados pelo Workbench — não podem ser
produzidos automaticamente por código. Por isso deixamos aqui o roteiro exato e
o script `ddl.sql` pronto para importar, bastando seguir os passos acima.
